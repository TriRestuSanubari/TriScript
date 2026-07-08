<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('isLoggedIn')) {
            return redirect()->to(session('role') === 'admin' ? '/admin' : '/');
        }
        return $this->authView('auth/login', 'Login - TriScript');
    }

    public function loginProcess()
    {
        if (!$this->validate([
            'email' => 'required|valid_email',
            'password' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = model(UserModel::class)->verifyLogin(
            (string) $this->request->getPost('email'),
            (string) $this->request->getPost('password')
        );
        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id' => $user['id'],
            'username' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);
        return redirect()->to($user['role'] === 'admin' ? '/admin' : '/')
            ->with('success', 'Login berhasil.');
    }

    public function register()
    {
        if (session('isLoggedIn')) {
            return redirect()->to('/');
        }
        return $this->authView('auth/register', 'Register - TriScript');
    }

    public function registerProcess()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[191]|is_unique[users.email]',
            'phone' => 'permit_empty|min_length[10]|max_length[20]',
            'password' => 'required|min_length[6]|max_length[72]',
            'confirm_password' => 'required|matches[password]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('full_name'))
            ?: trim((string) $this->request->getPost('username'));
        model(UserModel::class)->insert([
            'name' => $name,
            'email' => strtolower((string) $this->request->getPost('email')),
            'phone' => $this->request->getPost('phone') ?: null,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'user',
        ]);
        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function forgot()
    {
        return $this->authView('auth/forgot', 'Lupa Password - TriScript');
    }

    public function forgotProcess()
    {
        if (!$this->validate([
        'email' => 'required|valid_email'
    ])) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $emailAddress = (string) $this->request->getPost('email');

    // Ambil data user
    $user = model(UserModel::class)
        ->where('email', $emailAddress)
        ->first();

    // Ambil nama user (jika ada)
    $name = $user['name'] ?? 'Pengguna';

    // Waktu request
    $requestTime = date('d F Y H:i:s');
    $expiredAt = date('d F Y H:i:s', strtotime('+1 hour'));
    // ========================================

    // Buat token reset
    $token = model(UserModel::class)->createResetToken($emailAddress);

    if ($token)
    {
        $email = service('email');

        $resetLink = site_url('reset-password/' . $token);

        $email->setTo($emailAddress);
        $email->setSubject('Reset Password TriScript');

            $message = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
</head>

<body style='
    font-family: Arial, sans-serif;
    background-color: #f3f4f6;
    padding: 30px;
'>

<div style='
    max-width: 600px;
    margin: auto;
    background: white;
    border: 4px solid black;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 8px 8px 0px black;
'>

    <!-- Header -->
    <div style='
        background: #F97316;
        padding: 30px;
        text-align: center;
    '>
        <h1 style='
            margin: 0;
            color: black;
            font-size: 32px;
        '>
            🔐 TriScript
        </h1>

        <p style='
            margin-top: 10px;
            color: black;
            font-size: 16px;
            font-weight: bold;
        '>
            Reset Password Request
        </p>
    </div>

    <!-- Content -->
    <div style='padding: 35px;'>

        <h2 style='margin-top:0; color:#111827;'>
            Halo, {$name} 👋
        </h2>

        <p style='color:#4b5563; line-height:1.8;'>
            Kami menerima permintaan untuk mereset password akun TriScript Anda.
        </p>

        <div style='
            background:#F9FAFB;
            border:2px solid #E5E7EB;
            border-radius:12px;
            padding:20px;
            margin:20px 0;
        '>

            <p style='margin:0 0 10px 0; color:#374151;'>
                <strong>📧 Email Akun:</strong><br>
                {$emailAddress}
            </p>

            <p style='margin:0 0 10px 0; color:#374151;'>
                <strong>📅 Waktu Permintaan:</strong><br>
                {$requestTime} WIB
            </p>

            <p style='margin:0; color:#374151;'>
                <strong>⏰ Link Berlaku Sampai:</strong><br>
                {$expiredAt} WIB
            </p>

        </div>

        <p style='color:#4b5563; line-height:1.8;'>
            Klik tombol di bawah ini untuk membuat password baru.
            Demi keamanan akun Anda, link ini hanya dapat digunakan satu kali.
        </p>

        <div style='text-align:center; margin:40px 0;'>

            <a href='{$resetLink}'
                style='
                    background:#22C55E;
                    color:black;
                    text-decoration:none;
                    padding:15px 35px;
                    border:3px solid black;
                    border-radius:12px;
                    font-weight:bold;
                    font-size:18px;
                    display:inline-block;
                    box-shadow:4px 4px 0px black;
                '>
                Reset Password →
            </a>

        </div>

        <!-- Security Notice -->
        <div style='
            background:#FEF3C7;
            border-left:6px solid #F59E0B;
            padding:20px;
            border-radius:10px;
            margin:25px 0;
        '>

            <h3 style='margin-top:0; color:#92400E;'>
                🔒 Informasi Keamanan
            </h3>

            <ul style='color:#92400E; line-height:1.8; padding-left:20px;'>
                <li>Jangan bagikan link reset ini kepada siapa pun.</li>
                <li>Link hanya dapat digunakan satu kali.</li>
                <li>Link akan otomatis kedaluwarsa setelah 1 jam.</li>
                <li>Jika Anda tidak melakukan permintaan ini, abaikan email ini.</li>
            </ul>

        </div>

        <p style='color:#6b7280; font-size:14px;'>
            Jika tombol tidak dapat diklik, salin dan buka tautan berikut di browser:
        </p>

        <p style='
            word-break: break-all;
            background:#f9fafb;
            padding:12px;
            border-radius:8px;
            border:1px solid #e5e7eb;
            font-size:13px;
        '>
            {$resetLink}
        </p>

        <hr style='margin:30px 0;'>

        <p style='color:#6b7280; font-size:14px;'>
            Jika Anda tidak meminta reset password, Anda dapat mengabaikan email ini dengan aman dan akun Anda tidak akan mengalami perubahan apa pun.
        </p>

        <p style='color:#6b7280; font-size:14px;'>
            Terima kasih,<br>
            <strong>Tim TriScript</strong>
        </p>

    </div>

    <!-- Footer -->
    <div style='
        background:#111827;
        color:white;
        text-align:center;
        padding:25px;
        font-size:13px;
    '>

        <strong>TriScript — Smart Food Ordering System</strong><br><br>

        © ".date('Y')." TriScript. All rights reserved.<br><br>

        Email ini dikirim secara otomatis oleh sistem TriScript.<br>
        Mohon untuk tidak membalas email ini karena pesan tidak dipantau oleh tim kami.

    </div>

</div>

</body>
</html>
";

            $email->setMessage($message);

            if (!$email->send()) {
                dd($email->printDebugger(['headers']));
            }
        }

        return redirect()
            ->to('/forgot-password')
            ->with('success', 'Jika email terdaftar, link reset password telah dikirim.');
    }

    public function reset(string $token)
    {
        $data = ['title' => 'Reset Password - TriScript', 'token' => $token];
        return view('layout/header', $data) . view('layout/navbar')
            . view('auth/reset', $data) . view('layout/footer');
    }

    public function resetProcess()
    {
        if (!$this->validate([
            'token' => 'required',
            'password' => 'required|min_length[6]|max_length[72]',
            'confirm_password' => 'required|matches[password]',
        ])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $ok = model(UserModel::class)->resetPassword(
            (string) $this->request->getPost('token'),
            (string) $this->request->getPost('password')
        );
        return $ok
            ? redirect()->to('/login')->with('success', 'Password berhasil diperbarui.')
            : redirect()->to('/forgot-password')->with('error', 'Tautan reset tidak valid atau kedaluwarsa.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Logout berhasil.');
    }

    private function authView(string $view, string $title): string
    {
        $data = compact('title');
        return view('layout/header', $data) . view('layout/navbar')
            . view($view, $data) . view('layout/footer');
    }
}
