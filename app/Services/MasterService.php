<?php

namespace App\Services;

use App\Models\Division;
use App\Models\Location;
use App\Models\SystemSetting;
use App\Models\University;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class MasterService
{
    // =====================================
    // USER MASTER
    // =====================================
    public function getPaginatedUsers(int $perPage = 10): LengthAwarePaginator
    {
        return User::latest()->paginate($perPage);
    }

    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }

    public function updateUser(User $user, array $data): bool
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $user->update($data);
    }

    public function deleteUser(User $user): ?bool
    {
        return $user->delete();
    }

    // =====================================
    // UNIVERSITY MASTER
    // =====================================
    public function getPaginatedUniversities(int $perPage = 10): LengthAwarePaginator
    {
        return University::latest()->paginate($perPage);
    }

    public function createUniversity(array $data): University
    {
        return University::create($data);
    }

    public function updateUniversity(University $university, array $data): bool
    {
        return $university->update($data);
    }

    public function deleteUniversity(University $university): ?bool
    {
        return $university->delete();
    }

    // =====================================
    // DIVISION MASTER
    // =====================================
    public function getPaginatedDivisions(int $perPage = 10): LengthAwarePaginator
    {
        return Division::latest()->paginate($perPage);
    }

    public function createDivision(array $data): Division
    {
        return Division::create($data);
    }

    public function updateDivision(Division $division, array $data): bool
    {
        return $division->update($data);
    }

    public function deleteDivision(Division $division): ?bool
    {
        return $division->delete();
    }

    // =====================================
    // LOCATION MASTER
    // =====================================
    public function getPaginatedLocations(int $perPage = 10): LengthAwarePaginator
    {
        return Location::latest()->paginate($perPage);
    }

    public function createLocation(array $data): Location
    {
        return Location::create($data);
    }

    public function updateLocation(Location $location, array $data): bool
    {
        return $location->update($data);
    }

    public function deleteLocation(Location $location): ?bool
    {
        return $location->delete();
    }

    // =====================================
    // SYSTEM SETTING MASTER
    // =====================================
    public function getAllSettings()
    {
        return SystemSetting::all();
    }

    public function updateSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            SystemSetting::setValue($key, $value);
        }
    }
}
