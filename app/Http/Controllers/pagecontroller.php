<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\contact;
use App\Models\register;
use App\Models\login;   
use App\Models\user;


class pagecontroller extends Controller

{

    public function home()
    {
        return view('home');
    }
    public function about()
    {
        return view('about');
    }
    public function contact()
    {
        return view('contact');
    }
    public function product()
    {
        return view('product');
    }
    public function login()
    {
        return view('login');
    }
    public function register()
    {
        return view('register');
    }
    public function store_contact(Request $request)
    { 
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255',
            'query'=>'required|string',
        ]);

    contact::create([
        'name'=>$request->input('name'),
        'email'=>$request->input('email'),
        'query'=>$request->input('query'),
    ]);
    return redirect()->back()->with('success','Your query has been submitted successfully.');
    }

    public function login_user(Request $request)
    {
        $credential=$request->validate([
            'name'=>'required|string|max:255',
            'password'=>'required|string|min:6',
        ]);
        if(Auth::attempt($credential)){ {
            $request->session()->regenerate();
            return redirect('/');
        } 
        } else {
            return redirect()->back()->withErrors(['Invalid credentials. Please try again.']);
        }
        
    }
    public function register_user(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255',
            'password'=>'required|string|min:6',
        ]);
        user::create([
            'name'=>$request->input('name'),
            'email'=>$request->input('email'),
            'password'=>bcrypt($request->input('password')),
        ]);
        return redirect()->back()->with('success','Registration successful. You can now log in.');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

}