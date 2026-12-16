<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\City;
use App\Models\TalentProfile;
use App\Models\User;
use App\Services\ShortlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request, ShortlistService $shortlistService): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $previousSessionId = $request->session()->getId();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->onlyInput('email');
        }

        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            return back()
                ->withErrors(['email' => 'Your account has been deactivated. Please contact CASTLIX support.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $shortlistService->migrateSessionToUser($previousSessionId, $user);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        $cities = City::active()->orderBy('name')->get();
        return view('auth.register', compact('cities'));
    }

    public function register(RegisterRequest $request, ShortlistService $shortlistService): RedirectResponse
    {
        $data = $request->validated();
        $previousSessionId = $request->session()->getId();

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => $data['role'],
                'company_name' => $data['role'] === User::ROLE_CASTING_DIRECTOR ? ($data['company_name'] ?? null) : null,
                'is_active' => true,
            ]);

            if ($user->isTalent()) {
                TalentProfile::create([
                    'user_id' => $user->id,
                    'full_name' => $user->name,
                    'gender' => $data['gender'],
                    'category' => $data['category'],
                    'age' => $data['age'],
                    'city_id' => $data['city_id'],
                    'is_published' => false, // Draft until reviewed or completed
                    'is_featured' => false,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        $shortlistService->migrateSessionToUser($previousSessionId, $user);

        return redirect()->route('dashboard')->with(
            'success',
            $user->isTalent()
                ? 'Welcome to CASTLIX! Complete your portfolio details below so our casting team can publish your profile.'
                : 'Welcome to CASTLIX! Your Casting Director account is ready.'
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
