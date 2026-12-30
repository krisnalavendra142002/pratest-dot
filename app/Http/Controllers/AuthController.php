<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AuthController extends Controller
{
    private string $dir = 'backend.auth';

    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Redirect::route('dashboard.index');
        }

        return view($this->dir.'.login');
    }

    public function authenticate(AuthRequest $request): RedirectResponse
    {
        $identifier = (string) $request->validated('username');
        $password = (string) $request->validated('password');
        $remember = $request->boolean('remember');

        $credentials = [
            ['username' => $identifier, 'password' => $password],
            ['email' => $identifier, 'password' => $password],
            ['phone' => str_replace('-', '', $identifier), 'password' => $password],
        ];

        foreach ($credentials as $attempt) {
            if (Auth::attempt($attempt, $remember)) {
                User::whereId(Auth::id())->update([
                    'last_login_at' => now(),
                ]);

                $request->session()->regenerate();

                return Redirect::intended(route('dashboard.index'));
            }
        }

        return back()
            ->withErrors(['username' => __('string.email_phone_is_wrong')])
            ->withInput($request->only('username', 'remember'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route('auth.login')->with('success', __('message.logout_success'));
    }
}
