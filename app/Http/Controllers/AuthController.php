<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Show registration form
    public function showSignup()
    {
        return view('auth.signup');
    }

    // Ni handle user registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,student',
        ]);

        User::create($validated);

        return redirect('/login')->with('success', 'Account created. You can now login.');

    }

    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login logic
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $credentials['password'] === $user->password) {
        Session::put('user', $user);

        return redirect($user->role === 'admin'
            ? '/admin/dashboard'
            : '/student/dashboard');
        }

        return back()->withErrors(['login' => 'Invalid email or password']);
    }

    // Logout and clear session
    public function logout()
    {
        Session::forget('user');
        return redirect('/login')->with('success', 'You have been logged out.');
    }
}
