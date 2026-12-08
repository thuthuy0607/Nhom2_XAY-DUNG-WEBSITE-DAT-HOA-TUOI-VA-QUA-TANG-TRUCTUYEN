<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Fetch live weather for the showroom city from OpenWeatherMap API
     * and compute a floral preservation / delivery advisory.
     */
    public function getStoreWeather(): array
    {
        $apiKey = (string) config('services.openweather.key', '');
        $city = (string) config('services.openweather.city', 'Ho Chi Minh City,VN');
        $baseUrl = (string) config('services.openweather.url', 'https://api.openweathermap.org/data/2.5/weather');

        if ($apiKey === '') {
            return [
                'available' => false,
                'city' => $city,
                'reason' => 'Chưa cấu hình OPENWEATHER_API_KEY trong file .env.',
                'advisory' => 'Hoa tươi tại Bloom & Gift luôn được bảo quản ở 18–20°C và cấp ẩm chuyên dụng khi giao hỏa tốc 2H.',
            ];
        }

        $cached = Cache::get('store_weather_data');
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(5)->get($baseUrl, [
                'q' => $city,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang' => 'vi',
            ]);

            if (!$response->successful()) {
                Log::warning('OpenWeather API non-success response', [
                    'status' => $response->status(),
                ]);

                return [
                    'available' => false,
                    'city' => $city,
                    'reason' => 'Dịch vụ thời tiết OpenWeather tạm thời phản hồi lỗi (HTTP ' . $response->status() . ').',
                    'advisory' => 'Hệ thống giao hoa hỏa tốc 2H vẫn đang hoạt động bình thường với quy trình giữ ẩm tiêu chuẩn.',
                ];
            }

            $json = $response->json();
            $temp = isset($json['main']['temp']) ? round((float) $json['main']['temp'], 1) : null;
            $humidity = $json['main']['humidity'] ?? null;
            $condition = $json['weather'][0]['description'] ?? 'Ổn định';
            $mainCode = strtolower((string) ($json['weather'][0]['main'] ?? ''));
            $icon = $json['weather'][0]['icon'] ?? '01d';

            $result = [
                'available' => true,
                'city' => $json['name'] ?? $city,
                'temp' => $temp,
                'feels_like' => isset($json['main']['feels_like']) ? round((float) $json['main']['feels_like'], 1) : $temp,
                'humidity' => $humidity,
                'description' => ucfirst($condition),
                'icon_url' => "https://openweathermap.org/img/wn/{$icon}@2x.png",
                'advisory' => $this->buildFloralAdvisory($temp, $mainCode),
                'updated_at' => now()->format('H:i d/m/Y'),
            ];

            Cache::put('store_weather_data', $result, now()->addMinutes(15));

            return $result;
        } catch (\Throwable $e) {
            Log::warning('OpenWeather API connection error: ' . $e->getMessage());

            return [
                'available' => false,
                'city' => $city,
                'reason' => 'Không thể kết nối đến máy chủ OpenWeatherMap (lỗi mạng hoặc quá thời gian chờ).',
                'advisory' => 'Hoa tươi luôn được đóng gói chống sốc và giữ ẩm cẩn thận trong mọi điều kiện thời tiết.',
            ];
        }
    }

    private function buildFloralAdvisory(?float $temp, string $mainCode): string
    {
        if (str_contains($mainCode, 'rain') || str_contains($mainCode, 'thunderstorm') || str_contains($mainCode, 'drizzle')) {
            return 'Trời có mưa: Shipper sử dụng túi bọc chống nước chuyên dụng để bảo vệ giấy gói và cánh hoa luôn nguyên vẹn.';
        }

        if ($temp !== null && $temp >= 32) {
            return 'Thời tiết nắng nóng: Bó hoa được bổ sung gel giữ ẩm gốc và vận chuyển trong thùng cách nhiệt mát.';
        }

        return 'Thời tiết lý tưởng: Hoa tươi giữ độ nở rộ và hương thơm tự nhiên tốt nhất khi giao hỏa tốc 2H.';
    }
}
