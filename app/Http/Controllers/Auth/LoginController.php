<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('user')) {
            return $this->redirectByRole(session('user.role'));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $identifier = $request->username;
        $password   = $request->password;

        // Cari pengguna berdasarkan email atau politala_id
        $pengguna = Pengguna::where('email', $identifier)
            ->orWhere('politala_id', $identifier)
            ->first();

        if ($pengguna) {
            // Cek password secara aman:
            // 1. Jika di database tersimpan sebagai hash bcrypt ($2y$)
            // 2. Jika di database masih berupa plain text biasa (admin123456)
            $isPasswordValid = false;

            if (str_starts_with($pengguna->password, '$2y$') || str_starts_with($pengguna->password, '$2a$')) {
                $isPasswordValid = password_verify($password, $pengguna->password);
            } else {
                $isPasswordValid = ($password === $pengguna->password);
            }

            if ($isPasswordValid) {
                // Simpan data login ke session
                session([
                    'user' => [
                        'id'          => $pengguna->idPengguna,
                        'politala_id' => $pengguna->politala_id,
                        'nama'        => $pengguna->nama,
                        'email'       => $pengguna->email,
                        'role'        => $pengguna->role, // 'admin', 'dosen', 'koordinator'
                    ]
                ]);

                return $this->redirectByRole($pengguna->role);
            }
        }

        return back()->withErrors([
            'username' => 'Email/ID atau password salah.',
        ])->withInput();
    }

    public function logout()
    {
        session()->forget('user');
        session()->flush();
        
        return redirect('/login');
    }

    private function redirectByRole($role)
    {
        if (in_array($role, ['admin', 'dosen', 'koordinator'])) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    }
}