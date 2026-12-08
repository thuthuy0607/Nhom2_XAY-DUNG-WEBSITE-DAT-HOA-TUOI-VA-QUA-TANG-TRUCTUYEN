<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class GeocodingService
{
    public const DEFAULT_LAT = 10.776889;
    public const DEFAULT_LNG = 106.700806;

    public static function isValidCoordinates(mixed $lat, mixed $lng): bool
    {
        if ($lat === null || $lng === null || $lat === '' || $lng === '') {
            return false;
        }

        if (!is_numeric($lat) || !is_numeric($lng)) {
            return false;
        }

        $latF = (float) $lat;
        $lngF = (float) $lng;

        if (!is_finite($latF) || !is_finite($lngF)) {
            return false;
        }

        if ($latF < -90 || $latF > 90 || $lngF < -180 || $lngF > 180) {
            return false;
        }

        // Reject (0, 0) null-island sentinel coordinates
        if (abs($latF) < 0.0001 && abs($lngF) < 0.0001) {
            return false;
        }

        return true;
    }

    /**
     * Validate request coordinates when provided, or resolve safe non-null coordinates for the delivery address.
     *
     * @throws ValidationException
     */
    public function validateAndResolveOrderCoordinates(Request $request, string $address): array
    {
        $hasLatKey = $request->exists('latitude');
        $hasLngKey = $request->exists('longitude');

        if ($hasLatKey || $hasLngKey) {
            $lat = $request->input('latitude');
            $lng = $request->input('longitude');

            if ($lat === null || $lat === '' || $lng === null || $lng === '') {
                throw ValidationException::withMessages([
                    'latitude' => 'Tọa độ giao hàng không được để trống. Vui lòng chọn hoặc định vị địa chỉ trên bản đồ.',
                ]);
            }

            if (!self::isValidCoordinates($lat, $lng)) {
                throw ValidationException::withMessages([
                    'latitude' => 'Tọa độ giao hàng không hợp lệ. Vui lòng kiểm tra lại vị trí ghim trên bản đồ.',
                ]);
            }

            return [
                'latitude' => round((float) $lat, 6),
                'longitude' => round((float) $lng, 6),
            ];
        }

        if (!app()->runningUnitTests()) {
            $geo = $this->search($address, 1);
            if ($geo['ok'] && !empty($geo['results'][0])) {
                return [
                    'latitude' => round((float) $geo['results'][0]['lat'], 6),
                    'longitude' => round((float) $geo['results'][0]['lng'], 6),
                ];
            }
        }

        return [
            'latitude' => self::DEFAULT_LAT,
            'longitude' => self::DEFAULT_LNG,
        ];
    }

    public function search(string $query, int $limit = 5): array
    {
        $query = trim($query);
        if (mb_strlen($query) < 3) {
            return [
                'ok' => false,
                'status' => 'invalid_query',
                'results' => [],
                'message' => 'Vui lòng nhập ít nhất 3 ký tự địa chỉ để tìm vị trí.',
            ];
        }

        $limit = max(1, min(8, $limit));
        $cacheKey = 'geocode_search:' . md5(mb_strtolower($query) . '|' . $limit . '|' . (string) config('services.google_maps.key'));

        if ($cached = Cache::get($cacheKey)) {
            return $cached;
        }

        $googleKey = config('services.google_maps.key');
        $result = $googleKey
            ? $this->searchWithGoogle($query, $googleKey, $limit)
            : $this->searchWithNominatim($query, $limit);

        if ($result['ok']) {
            Cache::put($cacheKey, $result, now()->addMinutes(30));
        }

        return $result;
    }

    public function reverse(float $lat, float $lng): array
    {
        if (!self::isValidCoordinates($lat, $lng)) {
            return [
                'ok' => false,
                'status' => 'invalid_coordinates',
                'address' => null,
                'lat' => $lat,
                'lng' => $lng,
                'message' => 'Tọa độ bản đồ không hợp lệ.',
            ];
        }

        $cacheKey = 'geocode_reverse:' . round($lat, 5) . ',' . round($lng, 5) . '|' . (string) config('services.google_maps.key');
        if ($cached = Cache::get($cacheKey)) {
            return $cached;
        }

        $googleKey = config('services.google_maps.key');
        $result = $googleKey
            ? $this->reverseWithGoogle($lat, $lng, $googleKey)
            : $this->reverseWithNominatim($lat, $lng);

        if ($result['ok']) {
            Cache::put($cacheKey, $result, now()->addMinutes(30));
        }

        return $result;
    }

    private function searchWithNominatim(string $query, int $limit): array
    {
        try {
            $response = Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'MayFlower-BloomGift/1.0 (contact@mayflower.local)',
                    'Accept-Language' => 'vi-VN,vi;q=0.9,en;q=0.8',
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'jsonv2',
                    'addressdetails' => 1,
                    'limit' => $limit,
                    'countrycodes' => 'vn',
                    'accept-language' => 'vi',
                ]);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'status' => 'api_error',
                    'results' => [],
                    'message' => 'Dịch vụ bản đồ tạm thời không phản hồi. Địa chỉ bạn đã nhập vẫn được giữ nguyên.',
                ];
            }

            $rows = $response->json();
            if (!is_array($rows) || empty($rows)) {
                return [
                    'ok' => false,
                    'status' => 'not_found',
                    'results' => [],
                    'message' => 'Không tìm thấy chính xác địa chỉ trên bản đồ. Bạn có thể kéo ghim hoặc chọn trực tiếp trên bản đồ.',
                ];
            }

            $mapped = [];
            foreach ($rows as $item) {
                $lat = $item['lat'] ?? null;
                $lng = $item['lon'] ?? null;
                if (!self::isValidCoordinates($lat, $lng)) {
                    continue;
                }
                $mapped[] = [
                    'display_name' => $item['display_name'] ?? $query,
                    'lat' => round((float) $lat, 6),
                    'lng' => round((float) $lng, 6),
                ];
            }

            if (empty($mapped)) {
                return [
                    'ok' => false,
                    'status' => 'not_found',
                    'results' => [],
                    'message' => 'Không tìm thấy tọa độ hợp lệ cho địa chỉ này.',
                ];
            }

            return [
                'ok' => true,
                'status' => 'ok',
                'results' => $mapped,
                'message' => 'Đã tìm thấy vị trí tương ứng với địa chỉ.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 'api_error',
                'results' => [],
                'message' => 'Không thể kết nối dịch vụ tìm kiếm bản đồ. Địa chỉ bạn đã nhập vẫn được giữ nguyên.',
            ];
        }
    }

    private function reverseWithNominatim(float $lat, float $lng): array
    {
        try {
            $response = Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'MayFlower-BloomGift/1.0 (contact@mayflower.local)',
                    'Accept-Language' => 'vi-VN,vi;q=0.9,en;q=0.8',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'lat' => $lat,
                    'lon' => $lng,
                    'format' => 'jsonv2',
                    'addressdetails' => 1,
                    'zoom' => 18,
                    'accept-language' => 'vi',
                ]);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'status' => 'api_error',
                    'address' => null,
                    'lat' => round($lat, 6),
                    'lng' => round($lng, 6),
                    'message' => 'Không lấy được địa chỉ từ bản đồ (mất kết nối hoặc quá tải). Địa chỉ hiện tại vẫn được giữ nguyên.',
                ];
            }

            $data = $response->json();
            $addressText = is_array($data) ? ($data['display_name'] ?? null) : null;
            if (!$addressText) {
                return [
                    'ok' => false,
                    'status' => 'not_found',
                    'address' => null,
                    'lat' => round($lat, 6),
                    'lng' => round($lng, 6),
                    'message' => 'Không xác định được tên đường tại vị trí ghim này. Vui lòng nhập tay địa chỉ cụ thể.',
                ];
            }

            return [
                'ok' => true,
                'status' => 'ok',
                'address' => $addressText,
                'lat' => round($lat, 6),
                'lng' => round($lng, 6),
                'message' => 'Đã cập nhật địa chỉ theo vị trí ghim trên bản đồ.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 'api_error',
                'address' => null,
                'lat' => round($lat, 6),
                'lng' => round($lng, 6),
                'message' => 'Lỗi kết nối dịch vụ bản đồ. Địa chỉ bạn đã nhập vẫn được giữ nguyên.',
            ];
        }
    }

    private function searchWithGoogle(string $query, string $apiKey, int $limit): array
    {
        try {
            $response = Http::timeout(6)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'address' => $query,
                'language' => 'vi',
                'region' => 'vn',
                'key' => $apiKey,
            ]);

            if (!$response->successful()) {
                return $this->searchWithNominatim($query, $limit);
            }

            $json = $response->json();
            if (($json['status'] ?? '') !== 'OK' || empty($json['results'])) {
                return [
                    'ok' => false,
                    'status' => 'not_found',
                    'results' => [],
                    'message' => 'Không tìm thấy vị trí phù hợp với địa chỉ này.',
                ];
            }

            $mapped = [];
            foreach (array_slice($json['results'], 0, $limit) as $item) {
                $loc = $item['geometry']['location'] ?? null;
                if (!$loc || !self::isValidCoordinates($loc['lat'] ?? null, $loc['lng'] ?? null)) {
                    continue;
                }
                $mapped[] = [
                    'display_name' => $item['formatted_address'] ?? $query,
                    'lat' => round((float) $loc['lat'], 6),
                    'lng' => round((float) $loc['lng'], 6),
                ];
            }

            return [
                'ok' => !empty($mapped),
                'status' => !empty($mapped) ? 'ok' : 'not_found',
                'results' => $mapped,
                'message' => !empty($mapped) ? 'Đã tìm thấy vị trí tương ứng với địa chỉ.' : 'Không tìm thấy vị trí phù hợp.',
            ];
        } catch (\Throwable $e) {
            return $this->searchWithNominatim($query, $limit);
        }
    }

    private function reverseWithGoogle(float $lat, float $lng, string $apiKey): array
    {
        try {
            $response = Http::timeout(6)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'latlng' => "{$lat},{$lng}",
                'language' => 'vi',
                'key' => $apiKey,
            ]);

            if (!$response->successful()) {
                return $this->reverseWithNominatim($lat, $lng);
            }

            $json = $response->json();
            $addressText = $json['results'][0]['formatted_address'] ?? null;
            if (!$addressText) {
                return $this->reverseWithNominatim($lat, $lng);
            }

            return [
                'ok' => true,
                'status' => 'ok',
                'address' => $addressText,
                'lat' => round($lat, 6),
                'lng' => round($lng, 6),
                'message' => 'Đã cập nhật địa chỉ theo vị trí ghim trên bản đồ.',
            ];
        } catch (\Throwable $e) {
            return $this->reverseWithNominatim($lat, $lng);
        }
    }
}
