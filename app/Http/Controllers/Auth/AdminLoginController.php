<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;



class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('masuk');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            // 'cf-turnstile-response' => 'required',
        ]);

        // $captchaResponse = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
        //     'secret' => env('TURNSTILE_SECRET_KEY'),
        //     'response' => $request->input('cf-turnstile-response'),
        //     'remoteip' => $request->ip(),
        // ]);

        // if (!$captchaResponse->json('success')) {
        //     return back()->withErrors(['captcha' => 'Verifikasi CAPTCHA gagal, silakan coba lagi.']);
        // }

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::guard('admin')->login($admin);
            return redirect()
                ->route('panggilan.pengaduan')
                ->with('success', 'Selamat datang, ' . $admin->username . '!');
        }


        return back()->withErrors(['login' => 'Username atau password salah!']);
    }




    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('logout_success', 'Anda telah berhasil logout.');
    }
}
