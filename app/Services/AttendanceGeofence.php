<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Validation\ValidationException;

class AttendanceGeofence
{
    public function verify(Branch $branch, float $latitude, float $longitude, float $accuracy): void
    {
        if ($branch->latitude === null || $branch->longitude === null) {
            throw ValidationException::withMessages([
                'location' => __('my.branch_location_missing'),
            ]);
        }

        if ($accuracy > 100) {
            throw ValidationException::withMessages([
                'location' => __('my.location_accuracy_low'),
            ]);
        }

        $distance = $this->distanceMeters(
            (float) $branch->latitude,
            (float) $branch->longitude,
            $latitude,
            $longitude,
        );

        if ($distance > (int) $branch->attendance_radius_m) {
            throw ValidationException::withMessages([
                'location' => __('my.outside_geofence'),
            ]);
        }
    }

    private function distanceMeters(float $latitudeA, float $longitudeA, float $latitudeB, float $longitudeB): float
    {
        $earthRadius = 6371000;
        $latDelta = deg2rad($latitudeB - $latitudeA);
        $lngDelta = deg2rad($longitudeB - $longitudeA);
        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($latitudeA)) * cos(deg2rad($latitudeB)) * sin($lngDelta / 2) ** 2;

        return 2 * $earthRadius * atan2(sqrt($a), sqrt(1 - $a));
    }
}
