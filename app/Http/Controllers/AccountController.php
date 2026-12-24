<?php

namespace App\Http\Controllers;

use App\Http\Requests\AcademicRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function enter(Request $r)
    {
        $new = $r->routeIs('signup');
        $data = $r->validate(['email' => 'required|email|max:200'.($new ? '|unique:users' : ''), 'password' => 'required|string|min:8|max:72'.($new ? '|confirmed' : '')] + ($new ? ['name' => 'required|string|max:100'] : []));
        if ($new) {
            Auth::login(User::create($data));
        } elseif (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Check your email and password.']);
        }
        $r->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }

    public function profile(AcademicRequest $r)
    {
        $data = $r->safe()->except('current_password');
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $r->user()->forceFill($data)->save();

        return back()->with('success', 'Settings saved');
    }
}
