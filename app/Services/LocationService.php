<?php

namespace App\Services;

class LocationService
{
    /**
     * Calculate distance between two GPS coordinates in meters using Haversine Formula.
     */
    public function calculateDistanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Earth radius in meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Check if a location coordinate is within allowed radius.
     */
    public function isWithinRadius(float $userLat, float $userLon, float $officeLat, float $officeLon, int $radiusMeters): bool
    {
        $distance = $this->calculateDistanceMeters($userLat, $userLon, $officeLat, $officeLon);
        return $distance <= $radiusMeters;
    }
}
