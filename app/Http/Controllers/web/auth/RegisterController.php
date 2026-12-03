<?php

namespace App\Http\Controllers\web\auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function index()
    {
        return view('pages.auth.register');
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'regex:/^[A-Za-z]+\s[A-Za-z]+(\s[A-Za-z]+)*$/'],
            'email' => ['required', 'email', 'unique:admins', 'unique:fixers', 'unique:clients'],
            'password' => ['required', 'min:8', 'confirmed'],
            'gender' => ['required', 'in:male,female'],
        ]);

        $admin = new Admin();

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = $request->password;
        $admin->gender = $request->gender;
        $admin->save();
        return redirect()->back()->with('success', 'Admin added successfully.');
    }
}
