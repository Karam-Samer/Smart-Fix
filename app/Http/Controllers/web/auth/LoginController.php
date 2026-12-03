<?php

namespace App\Http\Controllers\web\auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'exists:admins,email'],
            'password' => ['required', 'min:8'],
        ]);

        if (Auth::attempt($credentials, $request->rememberMe)) {

            $admin = Auth::user();

            if ($admin->is_banned) {
                Auth::logout();
                return back()->withErrors([
                    'unauthorized' => 'Your account is banned.'
                ]);
            }

            $admin->online = true;
            $admin->save();
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors([
            'unauthorized' => 'Invalid credentials.'
        ]);
    }

    public function logout()
    {
        $admin = Auth::user();
        if ($admin) {
            $admin->online = false;
            $admin->save();
        }
        Auth::logout();
        return redirect()->route('home');
    }
}
