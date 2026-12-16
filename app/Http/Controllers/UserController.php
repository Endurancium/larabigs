<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    //Show User Registration form
    public function register(){
        return view('main.user');
    }

    public function store(Request $request){
        $formfields = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
            ]
        );

        $user = User::create($formfields);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('main.homepage')->with('status', 'Registration successful');
    }

    //Log out
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('main.homepage')->with('status', 'Logged out');
    }

    //Show login form
    public function loginform(){
        return view('main.login');
    }

    // To login
    public function login(Request $request){
        $formfields = $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required|string'
            ]
        );

        if (Auth::attempt($formfields)) {
            $request->session()->regenerate();

            return redirect()->route('main.homepage')->with('status', 'Welcome');
        }

        throw ValidationException::withMessages([
            'credentials' => 'Invalid Login Credentials'
        ]);
    }
}