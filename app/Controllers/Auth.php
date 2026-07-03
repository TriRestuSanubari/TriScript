<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        $data = ['title' => 'Login - TriScript'];
        
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('auth/login')
             . view('layout/footer');
    }
    
    public function loginProcess()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        // Simple validation for demo
        if ($email === 'user@triscript.com' && $password === 'password') {
            session()->set([
                'isLoggedIn' => true,
                'username' => 'User TriScript',
                'email' => $email
            ]);
            return redirect()->to('/')->with('success', 'Login berhasil');
        }
        
        return redirect()->back()->with('error', 'Email atau password salah');
    }
    
    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        $data = ['title' => 'Register - TriScript'];
        
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('auth/register')
             . view('layout/footer');
    }
    
    public function registerProcess()
    {
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        
        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Password tidak cocok');
        }
        
        session()->set([
            'isLoggedIn' => true,
            'username' => $username,
            'email' => $email
        ]);
        
        return redirect()->to('/')->with('success', 'Registrasi berhasil');
    }
    
    public function forgot()
    {
        $data = ['title' => 'Lupa Password - TriScript'];
        
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('auth/forgot')
             . view('layout/footer');
    }
    
    public function forgotProcess()
    {
        $email = $this->request->getPost('email');
        return redirect()->to('/login')->with('success', 'Link reset password telah dikirim ke email Anda');
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Logout berhasil');
    }
}