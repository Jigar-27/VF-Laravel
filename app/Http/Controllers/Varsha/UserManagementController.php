<?php

namespace App\Http\Controllers\Varsha;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function create(Request $request): View
    {
        $sessionRole = (int) $request->session()->get('varsha_role');
        $allowedRoles = $sessionRole === 1 ? [2, 3, 4, 5, 6] : [2, 3, 4, 5];

        return view('varsha.users.create', [
            'roles' => collect(config('varsha.roles', []))->only($allowedRoles)->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $sessionRole = (int) $request->session()->get('varsha_role');
        $allowedRoles = $sessionRole === 1 ? ['2', '3', '4', '5', '6'] : ['2', '3', '4', '5'];

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'mobile_no' => ['required', 'string', 'max:15', Rule::unique('user', 'mobile_no')],
            'password'  => ['required', 'string', 'min:3'],
            'role'      => ['required', Rule::in($allowedRoles)],
        ]);

        DB::table('user')->insert([
            'name'      => $validated['name'],
            'mobile_no' => $validated['mobile_no'],
            'password'  => $validated['password'],
            'role'      => (string) $validated['role'],
        ]);

        return redirect()->route('varsha.users.create')->with('status', 'User created successfully.');
    }
}
