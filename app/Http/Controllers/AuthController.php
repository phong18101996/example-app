<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\AuthRepository;

class AuthController extends Controller
{
    protected AuthRepository $auth;

    public function __construct(AuthRepository $auth)
    {
        $this->auth = $auth;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = $this->auth->attemptLogin($credentials);

        if (!$user) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'email' => 'Sai tài khoản hoặc mật khẩu.'
                ]
            ], 422);
        }

        return response()->json([
            'success' => true,
            'user' => $user,
            'redirect' => route('admin.dashboard')
        ]);
    }

    public function register_view()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $this->auth->register($data);

        return redirect()->route('welcome');
    }

    public function logout()
    {
        $this->auth->logout();
        return redirect('/login');
    }
}
