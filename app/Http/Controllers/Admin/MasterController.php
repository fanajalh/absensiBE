<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Mentor;
use App\Models\School;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Support\SecurityHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MasterController extends Controller
{
    public function mentors(): View
    {
        $mentors = Mentor::query()->withCount('students')->latest()->get();

        return view('admin.master.mentors', compact('mentors'));
    }

    public function storeMentor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:mentors,email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'division' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $email = strtolower(trim($validated['email']));
        $generatedPassword = empty($validated['password']) ? Str::password(12, symbols: false) : null;
        $plainPassword = $generatedPassword ?? $validated['password'];

        DB::transaction(function () use ($validated, $email, $plainPassword) {
            $user = User::query()->create([
                'name' => trim($validated['name']),
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'role' => 'mentor',
                'phone' => $validated['phone'] ?? null,
            ]);

            Mentor::query()->create([
                'user_id' => $user->id,
                'name' => trim($validated['name']),
                'email' => $email,
                'phone' => $validated['phone'] ?? null,
                'division' => $validated['division'] ?? null,
                'is_active' => true,
            ]);
        });

        SecurityHelper::forgetLandingHome();

        $msg = $generatedPassword
            ? "Mentor berhasil ditambahkan. Password sementara (catat sekarang): {$generatedPassword}"
            : 'Mentor & akun login mentor berhasil ditambahkan.';

        return back()->with('success', $msg);
    }

    public function destroyMentor(Mentor $mentor): RedirectResponse
    {
        $user = $mentor->user;
        $mentor->delete();

        if ($user && $user->isMentor()) {
            $user->tokens()->delete();
            $user->delete();
        }

        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Mentor & akun login berhasil dihapus.');
    }

    public function schools(): View
    {
        $schools = School::query()->withCount('students')->latest()->get();

        return view('admin.master.schools', compact('schools'));
    }

    public function storeSchool(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        School::query()->create($validated);
        SecurityHelper::forgetRegisterOptions();
        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Sekolah partner berhasil ditambahkan.');
    }

    public function destroySchool(School $school): RedirectResponse
    {
        $school->delete();
        SecurityHelper::forgetRegisterOptions();
        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Sekolah berhasil dihapus.');
    }

    public function majors(): View
    {
        $majors = Major::query()->withCount('students')->latest()->get();

        return view('admin.master.majors', compact('majors'));
    }

    public function storeMajor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
        ]);

        Major::query()->create($validated);
        SecurityHelper::forgetRegisterOptions();

        return back()->with('success', 'Program keahlian berhasil ditambahkan.');
    }

    public function destroyMajor(Major $major): RedirectResponse
    {
        $major->delete();
        SecurityHelper::forgetRegisterOptions();

        return back()->with('success', 'Program keahlian berhasil dihapus.');
    }

    public function workSchedule(): View
    {
        $schedule = WorkSchedule::active();

        return view('admin.master.work-schedule', compact('schedule'));
    }

    public function updateWorkSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'office_address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:5000'],
            'check_in_start' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'check_in_end' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'late_after' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'check_out_start' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
        ]);

        $schedule = WorkSchedule::query()->where('is_active', true)->first();
        if ($schedule) {
            $schedule->update($validated);
        } else {
            WorkSchedule::query()->create($validated + ['is_active' => true]);
        }

        return back()->with('success', 'Jam kerja & lokasi kantor GPS berhasil diperbarui.');
    }

    public function users(): View
    {
        $users = User::query()->latest()->paginate(20);

        return view('admin.master.users', compact('users'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,mentor,siswa'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = User::query()->create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if ($validated['role'] === 'mentor') {
            $existingMentor = Mentor::query()->where('email', $user->email)->first();
            if ($existingMentor) {
                $existingMentor->update(['user_id' => $user->id]);
            } else {
                Mentor::query()->create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'is_active' => true,
                ]);
            }
        }

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun yang sedang login.']);
        }

        $user->tokens()->delete();
        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}
