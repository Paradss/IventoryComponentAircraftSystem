<?php

namespace App\Http\Controllers;

use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class OtpController extends Controller
{
    public function form()
    {
        return view('user.otpinput');
    }

    public function sendOtp(Request $request)
    {
        // Validasi input email
        $request->validate(['email' => 'required|email']);

        // Cek email yang ada di session
        \Log::info('Email di session: ' . session('otp_email'));

        // Generate OTP 6 digit
        $otp = rand(100000, 999999);
        Session::put('otp', $otp);
        Session::put('otp_expire', now()->addMinutes(3));
        Session::put('otp_email', $request->email);  // Menyimpan email yang akan dikirim OTP

        // Cek email di session
        \Log::info('Email yang digunakan untuk OTP: ' . session('otp_email'));

        // Kirim OTP melalui email
        try {
            Mail::to($request->email)->send(new SendOtpMail($otp));
            \Log::info('OTP berhasil dikirim ke: ' . $request->email);
            return redirect('/otp')->with('success', 'OTP berhasil dikirim ke email Anda.');
        } catch (\Exception $e) {
            // Menangkap error jika gagal mengirim email
            \Log::error('Gagal mengirim OTP: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Terjadi kesalahan saat mengirim OTP: ' . $e->getMessage()]);
        }
    }

    public function verifyOtp(Request $request)
    {
        // Validasi input OTP
        $request->validate(['otp' => 'required']);

        // Cek apakah OTP sudah kadaluarsa
        if (now()->gt(Session::get('otp_expire'))) {
            return back()->withErrors(['otp' => 'OTP sudah kadaluarsa.']);
        }

        // Verifikasi OTP
        if ($request->otp == Session::get('otp')) {
            Session::forget(['otp', 'otp_expire']);
            return redirect('/')->with('success', 'Verifikasi berhasil!');
        }

        return back()->withErrors(['otp' => 'OTP tidak valid.']);
    }
}
