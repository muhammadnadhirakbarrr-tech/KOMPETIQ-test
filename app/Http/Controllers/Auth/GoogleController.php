<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            $email = $googleUser->getEmail();

            // 1. Simpan / perbarui ke tabel users (kredensial Google)
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name'      => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                ]
            );

            // 2. Pastikan akun muhammadnadhirakbar25@mhs.politala.ac.id terdaftar sebagai admin
            if ($email === 'muhammadnadhirakbar25@mhs.politala.ac.id') {
                Pengguna::updateOrCreate(
                    ['email' => $email],
                    [
                        'politala_id' => 'ADM002',
                        'nama'        => $googleUser->getName() ?: 'Muhammad Nadhir Akbar',
                        'role'        => 'admin',
                        'password'    => bcrypt('admin123'),
                    ]
                );
            }

            // 3. Cari pengguna di tabel pengguna (Master data Admin, Koordinator, Dosen)
            $pengguna = Pengguna::where('email', $email)->first();

            // 4. Validasi role: Hanya admin, koordinator, dan dosen yang diizinkan masuk
            if ($pengguna && in_array($pengguna->role, ['admin', 'koordinator', 'dosen'])) {
                Auth::login($user);

                // Set session user resmi sistem PBL
                session([
                    'user' => [
                        'id'          => $pengguna->idPengguna,
                        'politala_id' => $pengguna->politala_id,
                        'nama'        => $pengguna->nama,
                        'email'       => $pengguna->email,
                        'role'        => $pengguna->role, // 'admin', 'koordinator', 'dosen'
                        'avatar'      => $googleUser->getAvatar(),
                    ]
                ]);

                return redirect()->route('admin.dashboard');
            }

            // 5. Jika akun tidak terdaftar di tabel pengguna -> TOLAK!
            Auth::logout();
            session()->forget('user');
            session()->flush();

            return redirect()->route('login')->with('error', 'Akses ditolak! Akun (' . $email . ') tidak terdaftar.');

        } catch (\Exception $e) {
            Log::error('Google Login Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Gagal login via Google: ' . $e->getMessage());
        }
    }
}