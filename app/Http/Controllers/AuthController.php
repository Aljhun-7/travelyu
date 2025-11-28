<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
  public function showRegister()
  {
      return view('auth.register');
  }

  public function showLogin()
  {
      return view('auth.login');
  }

  public function register(Request $request)
  {
      $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:8|confirmed',
      ]);

        // Create NEW USER (default role = user)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'user',
            'password' => bcrypt($request->password)
        ]);

        Auth::login($user);

      return redirect()->route('index');
  }

  public function login(Request $request)
  {
$credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            // If Admin
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // If Normal User
            return redirect()->route('index');
        }

        return back()->with('error', 'Invalid email or password');
  }

  public function index()
    {
        return view('index'); // or any other view
    }

  public function logout(Request $request)
  {
      Auth::logout();

      $request->session()->invalidate();
      $request->session()->regenerateToken();

      return redirect()->route('index');
  }
}

