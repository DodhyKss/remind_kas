<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\BayarKas;
use App\Models\ListPembayaran;
use App\Models\PemasukanKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    // ===== Page =====
    public function dashboardSiswaPage() {
        $totalPemasukan = \App\Models\PemasukanKas::sum('jumlah_pemasukan');
        $totalPengeluaran = \App\Models\PengeluaranKas::sum('jumlah_pengeluaran');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $totalKasPribadi = \App\Models\BayarKas::where('user_id', Auth::user()->id)->sum('jumlah_bayar');

        return view('siswa.dashboard_siswa', compact('totalPemasukan', 'totalPengeluaran', 'saldoKas', 'totalKasPribadi'));
    }

    // ===== Bayar Kas =====
    public function bayarKasPage(Request $request) {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $getDataBayarUser = BayarKas::where('user_id', Auth::user()->id)
                            ->whereMonth('tanggal_bayar', $bulan)
                            ->whereYear('tanggal_bayar', $tahun)
                            ->get();

        return view('siswa.bayar_kas', compact('getDataBayarUser', 'bulan', 'tahun'));
    }

    // ===== Laporan Pembayaran Kas =====
    public function laporanPembayaranKasPage(Request $request) {
        $tgl_mulai = $request->tgl_mulai ?? date('Y-m-01');
        $tgl_akhir = $request->tgl_akhir ?? date('Y-m-t');

        $laporanBayar = BayarKas::where('user_id', Auth::user()->id)
                            ->whereBetween('tanggal_bayar', [$tgl_mulai, $tgl_akhir])
                            ->orderBy('tanggal_bayar', 'asc')
                            ->get();

        return view('siswa.laporan_pembayaran_kas', compact('laporanBayar', 'tgl_mulai', 'tgl_akhir'));
    }

    // ===== Profile =====
    public function profilePage() {
        return view('siswa.profile');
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

        $user = \App\Models\User::find(Auth::user()->id);
        $user->nama_lengkap = $request->nama_lengkap;
        $user->nis = $request->nis;
        $user->email = $request->email;
        
        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ===== Bayar Kas =====
    public function bayarKasAct(Request $request) {
        $tanggal_bayar = $request->tanggalBayar;
        $bulan = date('m', strtotime($tanggal_bayar));
        $tahun = date('Y', strtotime($tanggal_bayar));
        $getDataBayarUser = ListPembayaran::where('user_id', Auth::user()->id)->whereMonth('tanggal_bayar', $bulan)->whereYear('tanggal_bayar', $tahun)->where('minggu', $request->minggu)->whereIn('status', ['Pending', 'Lunas'])->first();
        if ($getDataBayarUser) {
            return redirect()->back()->with('error', 'Anda sudah membayar kas untuk minggu ini');
        } else {
            $getDataBayarKas = ListPembayaran::create([
                'user_id' => Auth::user()->id,
                'jumlah_bayar' => $request->nominal,
                'minggu' => $request->minggu,
                'tanggal_bayar' => $tanggal_bayar,
                'status' => 'Pending'
            ]);
            return redirect()->back()->with('success', 'Pembayaran kas berhasil, mohon tunggu persetujuan dari bendahara!');
        }
    }
}
