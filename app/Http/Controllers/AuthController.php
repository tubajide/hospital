<?php

namespace App\Http\Controllers;

use App\Models\PatientProfile;
use App\Models\User;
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
            return redirect()->route(Auth::user()->dashboardRoute());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'portal' => ['nullable', 'in:admin,doctor,patient'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            return back()
                ->withInput($request->only('email', 'portal'))
                ->withErrors(['email' => 'No matching account was found for those credentials.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (! empty($credentials['portal']) && $user->role !== $credentials['portal']) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $expected = match ($credentials['portal']) {
                'admin' => 'Administrator',
                'doctor' => 'Physician',
                default => 'Patient',
            };

            return back()
                ->withInput($request->only('email', 'portal'))
                ->withErrors(['email' => "This account is not registered for the {$expected} Portal. Please switch tabs above."]);
        }

        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        return redirect()->intended(route($user->dashboardRoute()));
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRoute());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'role' => 'patient',
                'password' => Hash::make($data['password']),
                'must_change_password' => false,
                'email_verified_at' => now(),
            ]);

            $mrn = 'MAWCH-' . str_pad((string) (10500 + $user->id), 5, '0', STR_PAD_LEFT);

            PatientProfile::create([
                'user_id' => $user->id,
                'mrn' => $mrn,
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'blood_group' => $data['blood_group'] ?: null,
                'allergies' => 'None reported yet',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('patient.dashboard')
            ->with('success', 'Your patient chart has been created. Welcome to Maryam Abacha Women & Children Hospital, Sokoto.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out securely.');
    }
}
