<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;

use function PHPUnit\Framework\throwException;

class UserController extends Controller
{
    //Show User Registration form
    public function register(){
        return view('main.user');
    }

   public function store(Request $request){
    $formfields=$request->validate(
       [
        'name'=>'required|string|unique:lars,Name',
        'email'=>'required|email|unique:lars,Gmail',
        'email_verified_at' => now(),
        'password'=>'required|string|min:2|confirmed'
       ]
    );
//Hashing password
//  $formfields['password']= bcrypt($formfields['password']);

//Ceate User table
 $User= User::create($formfields);

 Auth::login($User);

 return redirect()->route('main.homepage');


   } 
  //Log out
 public function logout(Request $request){
    
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('main.homepage')->with('status','Logged out');

 }
  //Show login form
 public function loginform(){
     return view('main.login');
 }
 // To login
 public function login(Request $request){
    $formfields=$request->validate(
        [
         'email'=>'required|email',
         'password'=>'required|string'
        ]
     );

     if(Auth::attempt($formfields)){
        $request->session()->regenerate();

        return redirect()->route('main.homepage')->with('status','Welcome');
     }
     throw ValidationException::withMessages([
        "credentials"=>"Invalid Login Credentials"
     ]);
 }
}
