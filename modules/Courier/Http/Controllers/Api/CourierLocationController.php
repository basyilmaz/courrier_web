<?php

declare(strict_types=1);

namespace Modules\Courier\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Courier\Events\CourierLocationUpdated;
use Modules\Courier\Models\Courier;
use Modules\Courier\Models\CourierLocation;

class CourierLocationController extends Controller
{
    public function store(Request $request, Courier $courier): JsonResponse
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'speed' => ['nullable', 'numeric'],
            'heading' => ['nullable', 'numeric'],
            'accuracy' => ['nullable', 'numeric'],
            'source' => ['nullable', 'string', 'max:30'],
            'recorded_at' => ['nullable', 'date'],
        ]);

        $location = CourierLocation::query()->create([
            'courier_id' => $courier->id,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'speed' => $data['speed'] ?? null,
            'heading' => $data['heading'] ?? null,
            'accuracy' => $data['accuracy'] ?? null,
            'source' => $data['source'] ?? null,
            'recorded_at' => $data['recorded_at'] ?? now(),
        ]);

        $courier->update([
            'last_latitude' => $location->latitude,
            'last_longitude' => $location->longitude,
            'last_location_at' => $location->recorded_at,
            'is_online' => true,
            'last_online_at' => now(),
        ]);

        event(new CourierLocationUpdated($courier, $location));

        return response()->json(['status' => 'ok']);
    }
}
