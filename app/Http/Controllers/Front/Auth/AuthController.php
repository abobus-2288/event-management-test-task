<?php

namespace App\Http\Controllers\Front\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->validated())) {
            return back()->withErrors(['login' => 'Неверный логин или пароль']);
        }

        return redirect()->route('events.index');
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['registered_at'] = now();

        User::create($data);

        return redirect()->route('login')->with('success', 'Регистрация успешно завершена. Пожалуйста, войдите в систему.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
