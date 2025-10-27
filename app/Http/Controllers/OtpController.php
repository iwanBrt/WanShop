<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    /**
     * Menampilkan form untuk memasukkan OTP.
     */
    public function showVerificationForm(): View
    {
        return view('auth.verify-otp');
    }

    /**
     * Memverifikasi OTP yang dimasukkan user.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        // 1. Validasi input, harus 6 digit angka
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        // 2. Ambil email user dari session yang kita simpan saat registrasi
        $email = session('email');
        if (!$email) {
            return redirect()->route('register')->withErrors(['email' => 'Sesi Anda telah berakhir, silakan coba daftar lagi.']);
        }

        // 3. Cari user berdasarkan email
        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register')->withErrors(['email' => 'User tidak ditemukan.']);
        }

        // 4. Cocokkan OTP dan pastikan belum kedaluwarsa
        if ($user->otp_code !== $request->otp || now()->gt($user->otp_expires_at)) {
            // Jika salah atau kedaluwarsa, kembali ke halaman OTP dengan pesan error
            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau telah kedaluwarsa.']);
        }

        // 5. Jika berhasil, bersihkan OTP dan loginkan user
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->email_verified_at = now(); // Kita tandai emailnya sebagai terverifikasi
        $user->save();

        Auth::login($user);
        session()->forget('email'); // Hapus email dari session

        return redirect()->route('dashboard');
    }
}