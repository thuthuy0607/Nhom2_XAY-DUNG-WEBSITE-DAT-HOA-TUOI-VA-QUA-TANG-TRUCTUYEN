<?php

namespace App\Http\Controllers;

use App\Services\GeocodingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function __construct(private readonly GeocodingService $geocoding)
    {
    }

    public function geocode(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $limit = (int) $request->query('limit', 5);

        $result = $this->geocoding->search($query, $limit);

        return response()->json($result);
    }

    public function reverse(Request $request): JsonResponse
    {
        $lat = $request->query('lat');
        $lng = $request->query('lng');

        if (!GeocodingService::isValidCoordinates($lat, $lng)) {
            return response()->json([
                'ok' => false,
                'status' => 'invalid_coordinates',
                'address' => null,
                'message' => 'Tọa độ không hợp lệ.',
            ], 422);
        }

        $result = $this->geocoding->reverse((float) $lat, (float) $lng);

        return response()->json($result);
    }
}
