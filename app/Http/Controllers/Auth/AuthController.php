<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // =============== Register Page ====================
    public function registerPage() {
        $kelas = Kelas::all();
        return view('auth.register', compact('kelas'));
    }

    // ======= proses register =========
    public function prosesRegister(Request $request) {
        
        $request->validate([
            'nama_lengkap' => 'required',
            'nis' => 'required',
            'kelas' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        User::create([
            'nama_lengkap' => $request->input('nama_lengkap'),
            'nis' => $request->input('nis'),
            'kelas_id' => $request->input('kelas'),
            'email' => $request->input('email'),
            'role' => 2,
            'password' => $request->input('password')
        ]);

        return redirect()->route('auth.login.page')->with('success', 'Berhasil membuat akun!');
    }

    // ========= proses login ============
    public function prosesLogin(Request $request) {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $username = $request->username;
        $password = $request->password;

        $user = User::where(function ($query) use ($username) {
            $query->where('nis', $username);
        })
        ->where('password', $password)
        ->first();

        if ($user && $user->role == 0) {
            Auth::login($user);
            return redirect()->route('admin.dashboard.page'); 
        } else if($user && $user->role == 1) {
            Auth::login($user);
            return redirect()->route('bendahara.dashboard.page'); 
        } else if($user && $user->role == 2) {
            Auth::login($user);
            return redirect()->route('siswa.dashboard.page'); 
        } else {
            return redirect()->back()->with('error', 'Gagal login, Silahkan cek Password atau NIS anda!');   
        }
    }

    // ========= proses logout ============
    public function logout() {
        Auth::logout();
        return redirect()->route('auth.login.page');
    }
}
