<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(){ return view('auth.login'); }
    public function showRegister(){ return view('auth.register'); }

    public function register(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed'
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'cliente'
        ]);

        return redirect()->route('login')->with('success','Cuenta creada con éxito');
    }

    public function login(Request $request){
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)){
            $user = Auth::user();
            if($user->role == 'admin') return redirect()->route('admin.dashboard');
            if($user->role == 'vendedor') return redirect()->route('vendedor.dashboard');
            return redirect()->route('cliente.dashboard');
        }
        return back()->withErrors(['email'=>'Credenciales incorrectas']);
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('login');
    }
}

