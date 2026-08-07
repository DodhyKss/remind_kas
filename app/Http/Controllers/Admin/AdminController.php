<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BayarKas;
use App\Models\Kelas;
use App\Models\ListPembayaran;
use App\Models\PemasukanKas;
use App\Models\PengeluaranKas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // =============== Dashboard ====================
    public function dashboardAdminPage() {
        $totalKelas = Kelas::count();
        $totalSiswa = User::where('role', 2)->count();
        $totalBendahara = User::where('role', 1)->count();
        $totalPemasukan = PemasukanKas::sum('jumlah_pemasukan');
        $totalPengeluaran = PengeluaranKas::sum('jumlah_pengeluaran');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        return view('admin.dashboard_admin', compact('totalKelas', 'totalSiswa', 'totalBendahara', 'totalPemasukan', 'totalPengeluaran', 'saldoKas'));
    }

    // =============== Kelas ====================
    public function kelasPage() {
        $daftarKelas = Kelas::withCount('siswa')->orderBy('nama_kelas', 'asc')->get();
        return view('admin.kelas', compact('daftarKelas'));
    }

    public function tambahKelasAct(Request $request) {
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas'
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Kelas dengan nama tersebut sudah ada.'
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas
        ]);

        return redirect()->back()->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function hapusKelasAct($id) {
        $kelas = Kelas::findOrFail($id);

        $jumlahSiswa = User::where('kelas_id', $kelas->kelas_id)->count();
        if ($jumlahSiswa > 0) {
            return redirect()->back()->with('error', 'Kelas tidak bisa dihapus karena masih memiliki ' . $jumlahSiswa . ' anggota.');
        }

        $kelas->delete();
        return redirect()->back()->with('success', 'Kelas berhasil dihapus!');
    }

    // =============== Bendahara ====================
    public function bendaharaPage() {
        $daftarBendahara = User::where('role', 1)->orderBy('nama_lengkap', 'asc')->get();
        $daftarKelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('admin.bendahara', compact('daftarBendahara', 'daftarKelas'));
    }

    public function tambahBendaharaAct(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nis' => 'required|unique:users,nis',
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar. Silakan gunakan NIS lain.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.'
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id,
            'email' => $request->email,
            'role' => 1,
            'password' => $request->password
        ]);

        return redirect()->back()->with('success', 'Bendahara berhasil ditambahkan!');
    }

    public function updateBendaharaAct(Request $request, $id) {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nis' => 'required|unique:users,nis,' . $id,
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'email' => 'required|email|unique:users,email,' . $id,
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar. Silakan gunakan NIS lain.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.'
        ]);

        $user = User::findOrFail($id);
        $user->nama_lengkap = $request->nama_lengkap;
        $user->nis = $request->nis;
        $user->kelas_id = $request->kelas_id;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
        $user->save();

        return redirect()->back()->with('success', 'Data bendahara berhasil diperbarui!');
    }

    public function hapusBendaharaAct($id) {
        $user = User::findOrFail($id);

        if ($user->id == Auth::user()->id) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus akun Anda sendiri.');
        }

        $jumlahBayar = BayarKas::where('user_id', $user->id)->count();
        $jumlahPending = ListPembayaran::where('user_id', $user->id)->count();
        if ($jumlahBayar > 0 || $jumlahPending > 0) {
            return redirect()->back()->with('error', 'Akun tidak bisa dihapus karena masih memiliki data pembayaran kas.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Bendahara berhasil dihapus!');
    }

    // =============== Siswa ====================
    public function siswaPage(Request $request) {
        $query = User::where('role', 2);
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        $daftarSiswa = $query->orderBy('nama_lengkap', 'asc')->get();
        $daftarKelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('admin.siswa', compact('daftarSiswa', 'daftarKelas'));
    }

    public function tambahSiswaAct(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nis' => 'required|unique:users,nis',
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar. Silakan gunakan NIS lain.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.'
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id,
            'email' => $request->email,
            'role' => 2,
            'password' => $request->password
        ]);

        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function updateSiswaAct(Request $request, $id) {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nis' => 'required|unique:users,nis,' . $id,
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'email' => 'required|email|unique:users,email,' . $id,
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar. Silakan gunakan NIS lain.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.'
        ]);

        $user = User::findOrFail($id);
        $user->nama_lengkap = $request->nama_lengkap;
        $user->nis = $request->nis;
        $user->kelas_id = $request->kelas_id;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
        $user->save();

        return redirect()->back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function hapusSiswaAct($id) {
        $user = User::findOrFail($id);

        $jumlahBayar = BayarKas::where('user_id', $user->id)->count();
        $jumlahPending = ListPembayaran::where('user_id', $user->id)->count();
        if ($jumlahBayar > 0 || $jumlahPending > 0) {
            return redirect()->back()->with('error', 'Akun tidak bisa dihapus karena masih memiliki data pembayaran kas.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Siswa berhasil dihapus!');
    }

    // =============== Profile ====================
    public function profilePage() {
        return view('admin.profile');
    }

    public function updateProfileAct(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nis' => 'required|unique:users,nis,' . Auth::user()->id,
            'email' => 'required|email|unique:users,email,' . Auth::user()->id,
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar. Silakan gunakan NIS lain.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.'
        ]);

        $user = User::find(Auth::user()->id);
        $user->nama_lengkap = $request->nama_lengkap;
        $user->nis = $request->nis;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}
