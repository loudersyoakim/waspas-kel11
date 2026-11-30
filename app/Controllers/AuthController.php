<?php

namespace App\Controllers;

use App\Libraries\CaptchaLib;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('waspas/beranda'));
        }

        return view('auth/login', [
            'title'         => 'WASPAS - KELOMPOK 11',
            'captcha_image' => (new CaptchaLib())->generateCaptcha(),
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'login'          => 'required',
            'password'       => 'required',
            'captcha_answer' => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Jawaban CAPTCHA hanya berlaku satu kali
        $expected = session()->get('captcha_result');
        session()->remove('captcha_result');

        if ($expected === null || (int) $this->request->getPost('captcha_answer') !== (int) $expected) {
            return redirect()->back()->with('error', 'Jawaban CAPTCHA salah.');
        }

        // Kredensial admin dibaca dari .env (admin.username dan admin.password)
        $validUser = (string) env('admin.username');
        $validPass = (string) env('admin.password');

        if ($validUser === '' || $validPass === '') {
            return redirect()->back()->with('error', 'Kredensial admin belum diatur di file .env.');
        }

        $login    = (string) $this->request->getPost('login');
        $password = (string) $this->request->getPost('password');

        if (! hash_equals($validUser, $login) || ! hash_equals($validPass, $password)) {
            return redirect()->back()->with('error', 'Username atau password salah.');
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'username'   => $login,
        ]);

        return redirect()->to(site_url('waspas/beranda'))->with('message', 'Login berhasil!');
    }

    public function logout()
    {
        session()->remove(['isLoggedIn', 'username']);
        session()->regenerate(true);

        return redirect()->to(site_url('auth/login'))->with('success', 'Anda berhasil logout.');
    }
}
