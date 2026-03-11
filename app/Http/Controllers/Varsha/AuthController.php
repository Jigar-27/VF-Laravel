<?php

namespace App\Http\Controllers\Varsha;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('varsha_logged_in')) {
            return redirect()->route('varsha.dashboard');
        }

        return view('varsha.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'name'     => ['required', 'string'],
            'password' => ['required'],
        ]);

        $user = DB::table('user')
            ->where('name', $credentials['name'])
            ->where('password', $credentials['password'])
            ->first();

        if (! $user) {
            return back()
                ->withErrors(['name' => 'Invalid name or password.'])
                ->onlyInput('name');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'varsha_logged_in' => true,
            'varsha_user_id'   => (int) $user->u_id,
            'varsha_role'      => (int) $user->role,
            'varsha_name'      => $user->name,
        ]);

        return redirect()->intended(route('varsha.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'varsha_logged_in',
            'varsha_user_id',
            'varsha_role',
            'varsha_name',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('varsha.login');
    }
}
