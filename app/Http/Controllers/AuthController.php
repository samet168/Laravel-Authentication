<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function index(){
        return view('index');
    }
    public function logout(){
        // return view('login');
        Auth::logout();
        return redirect()->route('auth.login')->with('success','Logout successful');
    }
    public function login(){
        return view('login');
    }
    public function processLogin(Request $request){
        $validated = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if($validated->passes()){
                $credentials =[
                    'email' => $request->email,
                    'password' => $request->password
                ];
                // Attempt login
                if (Auth::attempt($credentials)) {
                    return redirect()->route('auth.index')->with('success', 'Login successful');
                }else{
                    return redirect()->back()->with('error', 'Invalid email or password');
                }
        }else{
            return redirect()->route('auth.login')->withErrors($validated)->withInput();
        }
    }
    public function register(){
        return view('register');
    }
    public function processRegister(Request $request){
        // dd($request->all());
        $validated = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password',

        ]);
        if($validated->passes()){
            $user = new User();
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = Hash::make($request->password);
            $user->save();
            return redirect()->route('auth.login')->with('success','Registration successful');
        }else{

            return redirect()->route('auth.register')->withErrors($validated)->withInput();
        }


    }



}
