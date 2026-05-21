<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // 🔑 Save to database with hashed password
        User::create([
            'name' => 'New User', // <--- Add this line
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login.show')->with('success', 'Registration successful! Please log in.');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // 🔍 Query database & verify password
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Store user ID in session
            $request->session()->put('user_id', $user->id);
            return redirect()->route('logged.in');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function loggedIn()
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login.show');
        }

        return view('success');
    }
}