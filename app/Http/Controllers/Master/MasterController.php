<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\DivisionRequest;
use App\Http\Requests\Master\LocationRequest;
use App\Http\Requests\Master\UniversityRequest;
use App\Http\Requests\Master\UserRequest;
use App\Models\Division;
use App\Models\Location;
use App\Models\University;
use App\Models\User;
use App\Services\MasterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterController extends Controller
{
    public function __construct(
        protected MasterService $masterService
    ) {}

    public function index(): View
    {
        return view('master.index', [
            'users' => $this->masterService->getPaginatedUsers(),
            'universities' => $this->masterService->getPaginatedUniversities(),
            'divisions' => $this->masterService->getPaginatedDivisions(),
            'locations' => $this->masterService->getPaginatedLocations(),
            'settings' => $this->masterService->getAllSettings(),
        ]);
    }

    // --- USER CRUD ---
    public function storeUser(UserRequest $request): RedirectResponse
    {
        $this->masterService->createUser($request->validated());
        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function updateUser(UserRequest $request, User $user): RedirectResponse
    {
        $this->masterService->updateUser($user, $request->validated());
        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        $this->masterService->deleteUser($user);
        return back()->with('success', 'User berhasil dihapus.');
    }

    // --- UNIVERSITY CRUD ---
    public function storeUniversity(UniversityRequest $request): RedirectResponse
    {
        $this->masterService->createUniversity($request->validated());
        return back()->with('success', 'Universitas berhasil ditambahkan.');
    }

    public function updateUniversity(UniversityRequest $request, University $university): RedirectResponse
    {
        $this->masterService->updateUniversity($university, $request->validated());
        return back()->with('success', 'Universitas berhasil diperbarui.');
    }

    public function destroyUniversity(University $university): RedirectResponse
    {
        $this->masterService->deleteUniversity($university);
        return back()->with('success', 'Universitas berhasil dihapus.');
    }

    // --- DIVISION CRUD ---
    public function storeDivision(DivisionRequest $request): RedirectResponse
    {
        $this->masterService->createDivision($request->validated());
        return back()->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function updateDivision(DivisionRequest $request, Division $division): RedirectResponse
    {
        $this->masterService->updateDivision($division, $request->validated());
        return back()->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroyDivision(Division $division): RedirectResponse
    {
        $this->masterService->deleteDivision($division);
        return back()->with('success', 'Divisi berhasil dihapus.');
    }

    // --- LOCATION CRUD ---
    public function storeLocation(LocationRequest $request): RedirectResponse
    {
        $this->masterService->createLocation($request->validated());
        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function updateLocation(LocationRequest $request, Location $location): RedirectResponse
    {
        $this->masterService->updateLocation($location, $request->validated());
        return back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroyLocation(Location $location): RedirectResponse
    {
        $this->masterService->deleteLocation($location);
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }

    // --- SYSTEM SETTINGS UPDATE ---
    public function updateSettings(Request $request): RedirectResponse
    {
        $settings = $request->except('_token');
        $this->masterService->updateSettings($settings);
        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
