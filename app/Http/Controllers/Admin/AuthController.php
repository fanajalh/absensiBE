<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use App\Support\SecurityHelper;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            if (Auth::user()->isMentor()) {
                return redirect()->route('mentor.dashboard');
            }
            if (Auth::user()->isStudent()) {
                return redirect()->route('student.dashboard');
            }
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = strtolower(trim($credentials['email']));

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (! $user->isAdmin() && ! $user->isMentor() && ! $user->isStudent()) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun ini tidak memiliki akses ke sistem.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $defaultRoute = match (true) {
                $user->isMentor() => route('mentor.dashboard'),
                $user->isStudent() => route('student.dashboard'),
                default => route('admin.dashboard'),
            };

            return redirect()->intended($defaultRoute);
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(match (true) {
                Auth::user()->isMentor() => 'mentor.dashboard',
                Auth::user()->isStudent() => 'student.dashboard',
                default => 'admin.dashboard',
            });
        }

        $schools = School::query()->orderBy('name')->get(['id', 'name']);
        $majors = Major::query()->orderBy('name')->get(['id', 'name', 'code']);

        return view('admin.auth.register', compact('schools', 'majors'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'gender' => ['required', 'in:LAKI-LAKI,PEREMPUAN'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'school_id' => ['nullable', 'exists:schools,id'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'major_name' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        if (empty($validated['school_id']) && trim((string) ($validated['school_name'] ?? '')) === '') {
            return back()->withErrors(['school_id' => 'Asal sekolah wajib dipilih atau diisi.'])->withInput();
        }

        if (empty($validated['major_id']) && trim((string) ($validated['major_name'] ?? '')) === '') {
            return back()->withErrors(['major_id' => 'Program keahlian / jurusan wajib dipilih atau diisi.'])->withInput();
        }

        $user = DB::transaction(function () use ($validated, $request) {
            $schoolId = $validated['school_id'] ?? null;
            if (! $schoolId && ! empty($validated['school_name'])) {
                $schoolId = School::query()->firstOrCreate(['name' => trim($validated['school_name'])])->id;
                SecurityHelper::forgetRegisterOptions();
            }

            $majorId = $validated['major_id'] ?? null;
            if (! $majorId && ! empty($validated['major_name'])) {
                $majorId = Major::query()->firstOrCreate(['name' => trim($validated['major_name'])])->id;
                SecurityHelper::forgetRegisterOptions();
            }

            $startDate = Carbon::parse($validated['start_date']);
            $endDate = $startDate->copy()->addMonths((int) $validated['duration_months']);

            $user = User::query()->create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
                'phone' => trim($validated['phone']),
            ]);

            Student::query()->create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'major_id' => $majorId,
                'gender' => $validated['gender'],
                'phone' => trim($validated['phone']),
                'address' => trim($validated['address']),
                'has_laptop' => $request->boolean('has_laptop'),
                'is_boarding' => $request->boolean('is_boarding'),
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => 'PENDING',
            ]);

            SecurityHelper::forgetAdminCounts();

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')->with('success', 'Pendaftaran PKL berhasil! Silakan tunggu persetujuan Admin.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
