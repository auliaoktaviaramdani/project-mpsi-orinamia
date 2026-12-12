<?php

namespace App\Http\Controllers;

use Illuminate\Cache\RateLimiter as CacheRateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private function loginLimiter(): CacheRateLimiter
    {
        $store = app()->environment('testing') ? 'array' : 'file';

        return new CacheRateLimiter(Cache::store($store));
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $limiter = $this->loginLimiter();
        $throttleKey = 'login:'.Str::lower(trim($credentials['username'])).'|'.$request->ip();

        if ($limiter->tooManyAttempts($throttleKey, 5)) {
            $seconds = $limiter->availableIn($throttleKey);
            Log::warning('auth.login_throttled', [
                'username' => $credentials['username'],
                'ip' => $request->ip(),
                'retry_after' => $seconds,
            ]);

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
                ]);
        }

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $limiter->clear($throttleKey);
            $request->session()->regenerate();

            Log::info('auth.login_success', [
                'user_id' => Auth::id(),
                'role' => Auth::user()->role,
                'ip' => $request->ip(),
            ]);

            return redirect()->intended(route('dashboard'));
        }

        $limiter->hit($throttleKey, 60);
        Log::warning('auth.login_failed', [
            'username' => $credentials['username'],
            'ip' => $request->ip(),
        ]);

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        Log::info('auth.logout', [
            'user_id' => Auth::id(),
            'ip' => $request->ip(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
