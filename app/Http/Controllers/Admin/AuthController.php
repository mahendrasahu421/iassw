<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->role, ['member', 'user'])) {
                return redirect('/members')->with('info', 'You are logged in as a Member (' . $user->name . '). The Admin Portal is reserved for staff.');
            }
            return redirect('/admin');
        }

        return view('backend.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        // Check if this account belongs to a member / non-admin
        $account = \App\Models\User::where('email', $cred['email'])
            ->orWhere('email', str_ends_with($cred['email'], '@iassw-aiets.org')
                ? str_replace('@iassw-aiets.org', '@iassw.org', $cred['email'])
                : (str_ends_with($cred['email'], '@iassw.org')
                    ? str_replace('@iassw.org', '@iassw-aiets.org', $cred['email'])
                    : $cred['email']))
            ->first();

        if ($account && in_array($account->role, ['member', 'user'])) {
            return back()->withInput($request->only('email'))
                ->with('error', '⛔ Access Denied: Member accounts cannot log in through the Admin Portal. Please use the Member Login at ' . route('member.login') . '.');
        }

        $attemptSuccess = Auth::attempt($cred, $request->boolean('remember'));

        // Smart domain alias: support both @iassw.org and @iassw-aiets.org interchangeably
        if (!$attemptSuccess) {
            $email = $cred['email'];
            $altEmail = null;
            if (str_ends_with($email, '@iassw-aiets.org')) {
                $altEmail = str_replace('@iassw-aiets.org', '@iassw.org', $email);
            } elseif (str_ends_with($email, '@iassw.org')) {
                $altEmail = str_replace('@iassw.org', '@iassw-aiets.org', $email);
            }

            if ($altEmail && Auth::attempt(['email' => $altEmail, 'password' => $cred['password']], $request->boolean('remember'))) {
                $attemptSuccess = true;
            }
        }

        if ($attemptSuccess) {
            $user = Auth::user();

            if (in_array($user->role, ['member', 'user']) || !$user->canAccessAdminPanel()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withInput($request->only('email'))
                    ->with('error', '⛔ Access Denied: Member accounts cannot log in through the Admin Portal. Please use the Member Login at ' . route('member.login') . '.');
            }

            $request->session()->regenerate();

            $redirectTo = trim((string) $request->input('redirect', ''));
            if (
                $redirectTo !== ''
                && str_starts_with($redirectTo, '/')
                && !str_starts_with($redirectTo, '//')
                && !str_contains($redirectTo, "\r")
                && !str_contains($redirectTo, "\n")
            ) {
                return redirect($redirectTo)->with('success', 'Welcome back, ' . $user->name . '!');
            }

            if ($request->session()->has('url.intended')) {
                return redirect()->intended('/admin');
            }

            return redirect()->intended('/admin');
        }

        return back()->withErrors(['email' => 'Email or password is wrong.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $isAdminContext = $user
            && method_exists($user, 'canAccessAdminPanel')
            && $user->canAccessAdminPanel()
            && str_contains((string) url()->previous(), '/admin');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdminContext) {
            return redirect('/admin/login')->with('success', 'You have been signed out successfully.');
        }

        return redirect()->route('member.login')->with('success', 'You have been signed out successfully.');
    }
}
