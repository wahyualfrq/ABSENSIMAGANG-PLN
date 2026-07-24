<?php

namespace App\Services;

class LocationService
{
    /**
     * Flag: Dummy Location Provider mode for UI/UX Sprint.
     * Set to true to bypass real GPS calculation and always return true.
     */
    protected bool $isDummyMode = true;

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
     * In Dummy Location Provider mode, validation always returns true.
     */
    public function isWithinRadius(float $userLat, float $userLon, float $officeLat, float $officeLon, int $radiusMeters): bool
    {
        if ($this->isDummyMode) {
            return true;
        }

        $distance = $this->calculateDistanceMeters($userLat, $userLon, $officeLat, $officeLon);
        return $distance <= $radiusMeters;
    }
}
