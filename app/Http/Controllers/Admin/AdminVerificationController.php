<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Services\AdminVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminVerificationController extends Controller
{
    public function __construct(
        protected AdminVerificationService $verificationService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');

        // Query Database Peserta Magang untuk Konfirmasi Akun
        $query = Participant::with(['university', 'division', 'location', 'faceEnrollment']);

        // Filter Status Dropdown (all, pending, verified, rejected)
        if ($status && $status !== 'all') {
            if ($status === 'pending') {
                $query->where('status', 'pending');
            } elseif ($status === 'verified' || $status === 'active') {
                $query->whereIn('status', ['verified', 'active']);
            } elseif ($status === 'rejected') {
                $query->where('status', 'rejected');
            }
        }

        // Search Input (Nama, NIK, Universitas, Program Studi)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('study_program', 'like', "%{$search}%")
                  ->orWhereHas('university', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Database Pagination (10 Peserta Per Halaman)
        $participants = $query->latest()->paginate(10)->withQueryString();

        // Statistic Cards (Dihitung Realtime dari Database)
        $validatedCount = Participant::whereIn('status', ['verified', 'active'])->count();
        $pendingCount = Participant::where('status', 'pending')->count();
        $rejectedCount = Participant::where('status', 'rejected')->count();

        return view('admin.verifications.index', compact(
            'participants',
            'status',
            'search',
            'validatedCount',
            'pendingCount',
            'rejectedCount'
        ));
    }

    public function participantsList(Request $request): View
    {
        $status = $request->query('status', 'all');
        $divisionId = $request->query('division_id', 'all');
        $search = $request->query('search');

        // Query Participant with relations
        $query = Participant::with(['university', 'division', 'location', 'faceEnrollment']);

        // Filter Status (all, active, finished)
        if ($status && $status !== 'all') {
            if ($status === 'active') {
                $query->whereIn('status', ['verified', 'active'])
                      ->where(function ($q) {
                          $q->whereNull('end_date')->orWhere('end_date', '>=', now()->toDateString());
                      });
            } elseif ($status === 'finished') {
                $query->where(function ($q) {
                    $q->where('status', 'finished')
                      ->orWhere(function ($sub) {
                          $sub->whereIn('status', ['verified', 'active'])
                              ->where('end_date', '<', now()->toDateString());
                      });
                });
            }
        }

        // Filter Division
        if ($divisionId && $divisionId !== 'all') {
            $query->where('division_id', $divisionId);
        }

        // Search Input (Name, NIK, University Name, Study Program, Division Name)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('study_program', 'like', "%{$search}%")
                  ->orWhereHas('university', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('division', function ($d) use ($search) {
                      $d->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Paginate 10 items per page
        $participants = $query->latest()->paginate(10)->withQueryString();

        // Calculate Real Statistic Summary Cards
        $totalCount = Participant::whereIn('status', ['verified', 'active', 'finished'])->count();
        if ($totalCount === 0) {
            $totalCount = Participant::count();
        }

        $activeCount = Participant::whereIn('status', ['verified', 'active'])
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now()->toDateString());
            })->count();

        $finishedCount = Participant::where('status', 'finished')
            ->orWhere(function ($q) {
                $q->whereIn('status', ['verified', 'active'])->where('end_date', '<', now()->toDateString());
            })->count();

        $divisions = \App\Models\Division::orderBy('name')->get();
        $locations = \App\Models\Location::orderBy('name')->get();

        return view('admin.participants.index', compact(
            'participants',
            'status',
            'divisionId',
            'search',
            'totalCount',
            'activeCount',
            'finishedCount',
            'divisions',
            'locations'
        ));
    }

    public function show(Participant $participant): View
    {
        $participant->load(['university', 'division', 'location', 'faceEnrollment', 'verifier']);
        return view('admin.verifications.show', compact('participant'));
    }

    public function edit(Participant $participant): View|RedirectResponse
    {
        if (auth()->user()?->isMonitoring()) {
            return redirect()->route('verifications.index')->with('error', 'Role Monitoring hanya memiliki akses baca (Read-Only).');
        }

        $participant->load(['university', 'division', 'location', 'faceEnrollment']);
        $divisions = \App\Models\Division::orderBy('name')->get();
        $locations = \App\Models\Location::orderBy('name')->get();
        $universities = \App\Models\University::orderBy('name')->get();

        return view('admin.verifications.edit', compact('participant', 'divisions', 'locations', 'universities'));
    }

    public function verify(Request $request, Participant $participant): RedirectResponse
    {
        if (auth()->user()?->isMonitoring()) {
            return back()->with('error', 'Role Monitoring tidak diizinkan mengubah data (Read-Only).');
        }

        $action = $request->input('action', 'approve');

        if ($action === 'approve') {
            $this->verificationService->approve($participant);
            return redirect()->route('verifications.index')
                ->with('success', 'Pengajuan akun peserta ' . $participant->name . ' berhasil divalidasi.');
        }

        $reason = $request->input('rejection_reason') ?: 'Dokumen/data pengajuan tidak memenuhi persyaratan.';
        $this->verificationService->reject($participant, $reason);
        return redirect()->route('verifications.index')
            ->with('success', 'Pengajuan akun peserta ' . $participant->name . ' telah ditolak.');
    }

    public function update(Request $request, Participant $participant): RedirectResponse
    {
        if (auth()->user()?->isMonitoring()) {
            return back()->with('error', 'Role Monitoring tidak diizinkan mengubah data (Read-Only).');
        }

        $validated = $request->validate([
            'nik' => 'required|string|max:30',
            'name' => 'required|string|max:255',
            'gender' => 'required|string|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
            'university_name' => 'nullable|string|max:255',
            'university_id' => 'nullable|exists:universities,id',
            'study_program' => 'nullable|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'location_id' => 'nullable|exists:locations,id',
            'mentor_name' => 'required|string|max:255',
            'status' => 'nullable|string|in:pending,verified,active,finished,rejected',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // University Name updates
        if (!empty($validated['university_name'])) {
            $uni = \App\Models\University::firstOrCreate(['name' => trim($validated['university_name'])]);
            $validated['university_id'] = $uni->id;
        }
        unset($validated['university_name']);

        // Default location if not provided
        if (empty($validated['location_id'])) {
            $firstLocation = \App\Models\Location::first();
            $validated['location_id'] = $firstLocation ? $firstLocation->id : 1;
        }

        $participant->update($validated);

        return redirect()->back()
            ->with('success', 'Data peserta ' . $participant->name . ' berhasil diperbarui.');
    }

    public function destroy(Participant $participant): RedirectResponse
    {
        if (auth()->user()?->isMonitoring()) {
            return back()->with('error', 'Role Monitoring tidak diizinkan menghapus data (Read-Only).');
        }

        $participant->delete();
        return back()->with('success', 'Peserta berhasil dihapus.');
    }
}
