<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Mentor;
use App\Models\School;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Support\SecurityHelper;
use App\Support\SimpleExcel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MasterController extends Controller
{
    public function mentors(): View
    {
        $mentors = Mentor::query()->withCount('students')->latest()->get();

        return view('admin.master.mentors', compact('mentors'));
    }

    public function createMentor(): View
    {
        return view('admin.master.mentors-create');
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

        return redirect()->route('admin.mentors.index')->with('success', $msg);
    }

    public function editMentor(Mentor $mentor): View
    {
        return view('admin.master.mentors-edit', compact('mentor'));
    }

    public function updateMentor(Request $request, Mentor $mentor): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:mentors,email,'.$mentor->id.',id', 'unique:users,email,'.$mentor->user_id],
            'phone' => ['nullable', 'string', 'max:30'],
            'division' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $email = strtolower(trim($validated['email']));
        DB::transaction(function () use ($validated, $email, $mentor) {
            $mentor->update([
                'name' => trim($validated['name']),
                'email' => $email,
                'phone' => $validated['phone'] ?? null,
                'division' => $validated['division'] ?? null,
            ]);
            if ($mentor->user) {
                $userPayload = [
                    'name' => trim($validated['name']),
                    'email' => $email,
                    'phone' => $validated['phone'] ?? null,
                ];
                if (! empty($validated['password'])) {
                    $userPayload['password'] = Hash::make($validated['password']);
                }
                $mentor->user->update($userPayload);
            }
        });

        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.mentors.index')->with('success', 'Data mentor berhasil diperbarui.');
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

    public function createSchool(): View
    {
        return view('admin.master.schools-create');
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

        return redirect()->route('admin.schools.index')->with('success', 'Sekolah partner berhasil ditambahkan.');
    }

    public function editSchool(School $school): View
    {
        return view('admin.master.schools-edit', compact('school'));
    }

    public function updateSchool(Request $request, School $school): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $school->update($validated);
        SecurityHelper::forgetRegisterOptions();
        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.schools.index')->with('success', 'Data sekolah berhasil diperbarui.');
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

    public function createMajor(): View
    {
        return view('admin.master.majors-create');
    }

    public function storeMajor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
        ]);

        Major::query()->create($validated);
        SecurityHelper::forgetRegisterOptions();

        return redirect()->route('admin.majors.index')->with('success', 'Program keahlian berhasil ditambahkan.');
    }

    public function editMajor(Major $major): View
    {
        return view('admin.master.majors-edit', compact('major'));
    }

    public function updateMajor(Request $request, Major $major): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
        ]);

        $major->update($validated);
        SecurityHelper::forgetRegisterOptions();

        return redirect()->route('admin.majors.index')->with('success', 'Program keahlian berhasil diperbarui.');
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
            'gps_required' => ['nullable', 'boolean'],
            'check_in_start' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'check_in_end' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'late_after' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'check_out_start' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
        ]);

        $validated['gps_required'] = $request->boolean('gps_required');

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
        $users = User::query()
            ->whereIn('role', ['admin', 'mentor'])
            ->latest()
            ->paginate(20);

        return view('admin.master.users', compact('users'));
    }

    public function createUser(): View
    {
        return view('admin.master.users-create');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,mentor'],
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

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function editUser(User $user): View
    {
        return view('admin.master.users-edit', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,mentor'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
        ];
        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }
        $user->update($payload);

        return redirect()->route('admin.users.index')->with('success', 'Akun operasional berhasil diperbarui.');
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

    public function exportSchools(): StreamedResponse
    {
        $rows = School::query()->orderBy('name')->get()->map(fn (School $sc) => [
            $sc->name,
            $sc->address ?? '',
            $sc->contact_person ?? '',
            $sc->phone ?? '',
        ])->all();

        return SimpleExcel::download(
            'master-sekolah-'.now()->format('Ymd').'.xlsx',
            ['Nama Sekolah', 'Alamat', 'PIC / Kontak', 'Telepon'],
            $rows,
        );
    }

    public function importSchools(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ]);

        try {
            $rows = SimpleExcel::readRows($request->file('file'));
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        $created = 0;
        $updated = 0;
        foreach ($rows as $row) {
            $name = trim($row[0] ?? '');
            if ($name === '') {
                continue;
            }
            $payload = [
                'address' => trim($row[1] ?? '') ?: null,
                'contact_person' => trim($row[2] ?? '') ?: null,
                'phone' => trim($row[3] ?? '') ?: null,
            ];
            $existing = School::query()->whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                School::query()->create(['name' => $name] + $payload);
                $created++;
            }
        }

        SecurityHelper::forgetRegisterOptions();
        SecurityHelper::forgetLandingHome();

        return back()->with('success', "Import sekolah selesai: {$created} baru ditambahkan, {$updated} diperbarui.");
    }

    public function exportMajors(): StreamedResponse
    {
        $rows = Major::query()->orderBy('name')->get()->map(fn (Major $mj) => [
            $mj->name,
            $mj->code ?? '',
        ])->all();

        return SimpleExcel::download(
            'master-jurusan-'.now()->format('Ymd').'.xlsx',
            ['Nama Jurusan', 'Kode'],
            $rows,
        );
    }

    public function importMajors(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ]);

        try {
            $rows = SimpleExcel::readRows($request->file('file'));
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        $created = 0;
        $updated = 0;
        foreach ($rows as $row) {
            $name = trim($row[0] ?? '');
            if ($name === '') {
                continue;
            }
            $code = trim($row[1] ?? '') ?: null;
            $existing = Major::query()->whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
            if ($existing) {
                $existing->update(['code' => $code]);
                $updated++;
            } else {
                Major::query()->create(['name' => $name, 'code' => $code]);
                $created++;
            }
        }

        SecurityHelper::forgetRegisterOptions();

        return back()->with('success', "Import jurusan selesai: {$created} baru ditambahkan, {$updated} diperbarui.");
    }

    public function exportMentors(): StreamedResponse
    {
        $rows = Mentor::query()->orderBy('name')->get()->map(fn (Mentor $m) => [
            $m->name,
            $m->email,
            $m->phone ?? '',
            $m->division ?? '',
            '',
        ])->all();

        return SimpleExcel::download(
            'master-mentor-'.now()->format('Ymd').'.xlsx',
            ['Nama', 'Email', 'Telepon', 'Divisi', 'Password (Opsional)'],
            $rows,
        );
    }

    public function importMentors(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ]);

        try {
            $rows = SimpleExcel::readRows($request->file('file'));
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        foreach ($rows as $row) {
            $name = trim($row[0] ?? '');
            $email = strtolower(trim($row[1] ?? ''));
            $phone = trim($row[2] ?? '') ?: null;
            $division = trim($row[3] ?? '') ?: null;
            $rawPass = trim($row[4] ?? '');

            if ($name === '' || $email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            $existing = Mentor::query()->whereRaw('LOWER(email) = ?', [$email])->first();
            if ($existing) {
                $existing->update([
                    'name' => $name,
                    'phone' => $phone,
                    'division' => $division,
                ]);
                if ($existing->user) {
                    $uPayload = ['name' => $name, 'phone' => $phone];
                    if ($rawPass !== '' && strlen($rawPass) >= 8) {
                        $uPayload['password'] = Hash::make($rawPass);
                    }
                    $existing->user->update($uPayload);
                }
                $updated++;
                continue;
            }

            if (User::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
                $skipped++;
                continue;
            }

            $password = ($rawPass !== '' && strlen($rawPass) >= 8) ? $rawPass : Str::password(12, symbols: false);
            DB::transaction(function () use ($name, $email, $phone, $division, $password) {
                $user = User::query()->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'role' => 'mentor',
                    'phone' => $phone,
                ]);
                Mentor::query()->create([
                    'user_id' => $user->id,
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'division' => $division,
                    'is_active' => true,
                ]);
            });
            $created++;
        }

        SecurityHelper::forgetLandingHome();

        return back()->with('success', "Import mentor selesai: {$created} baru, {$updated} diperbarui, {$skipped} dilewati.");
    }
}
