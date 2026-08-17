<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\BayarKas;
use App\Models\PemasukanKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifikasiMail;

class BendaharaController extends Controller
{
    // dashboard bendahara page
    public function dashboardBendaharaPage() {
        $totalPemasukan = \App\Models\PemasukanKas::sum('jumlah_pemasukan');
        $totalPengeluaran = \App\Models\PengeluaranKas::sum('jumlah_pengeluaran');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $totalKasPribadi = \App\Models\BayarKas::where('user_id', Auth::user()->id)->sum('jumlah_bayar');

        return view('bendahara.dashboard_bendahara', compact('totalPemasukan', 'totalPengeluaran', 'saldoKas', 'totalKasPribadi'));
    }

    // ===== Bayar Kas =====
    public function bayarKasPage(Request $request) {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $getDataBayarUser = BayarKas::where('user_id', Auth::user()->id)
                            ->whereMonth('tanggal_bayar', $bulan)
                            ->whereYear('tanggal_bayar', $tahun)
                            ->get();

        return view('bendahara.bayar_kas', compact('getDataBayarUser', 'bulan', 'tahun'));
    }

    // ===== Laporan Pembayaran Kas =====
    public function laporanPembayaranKasPage(Request $request) {
        $tgl_mulai = $request->tgl_mulai ?? date('Y-m-01');
        $tgl_akhir = $request->tgl_akhir ?? date('Y-m-t');

        $laporanBayar = BayarKas::where('user_id', Auth::user()->id)
                            ->whereBetween('tanggal_bayar', [$tgl_mulai, $tgl_akhir])
                            ->orderBy('tanggal_bayar', 'asc')
                            ->get();

        return view('bendahara.laporan_pembayaran_kas', compact('laporanBayar', 'tgl_mulai', 'tgl_akhir'));
    }

    // ===== Profile =====
    public function profilePage() {
        return view('bendahara.profile');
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
        $getDataBayarUser = BayarKas::where('user_id', Auth::user()->id)->whereMonth('tanggal_bayar', $bulan)->whereYear('tanggal_bayar', $tahun)->where('minggu', $request->minggu)->first();
        if ($getDataBayarUser) {
            return redirect()->back()->with('error', 'Anda sudah membayar kas untuk minggu ini');
        } else {
            $getDataBayarKas = BayarKas::create([
                'user_id' => Auth::user()->id,
                'jumlah_bayar' => $request->nominal,
                'minggu' => $request->minggu,
                'tanggal_bayar' => $tanggal_bayar
            ]);

            PemasukanKas::create([
                'bayar_kas_id' => $getDataBayarKas->bayar_kas_id,
                'jenis_pemasukan' => 'Kas',
                'jumlah_pemasukan' => $request->nominal,
                'tanggal_pemasukan' => $tanggal_bayar
            ]);

            return redirect()->back()->with('success', 'Bayar kas berhasil');
        }
    }

    // ===== Daftar Pembayaran =====
    public function daftarPembayaranPage() {
        $daftarPembayaran = \App\Models\ListPembayaran::with('user')->where('status', 'Pending')->orderBy('created_at', 'desc')->get();
        return view('bendahara.daftar_pembayaran', compact('daftarPembayaran'));
    }

    public function terimaPembayaranAct($id) {
        $pembayaran = \App\Models\ListPembayaran::findOrFail($id);
        $pembayaran->status = 'Lunas';
        $pembayaran->save();

        // Masukkan data ke BayarKas
        $getDataBayarKas = BayarKas::create([
            'user_id' => $pembayaran->user_id,
            'jumlah_bayar' => $pembayaran->jumlah_bayar,
            'minggu' => $pembayaran->minggu,
            'tanggal_bayar' => $pembayaran->tanggal_bayar
        ]);

        // Masukkan data ke PemasukanKas
        PemasukanKas::create([
            'bayar_kas_id' => $getDataBayarKas->bayar_kas_id,
            'jenis_pemasukan' => 'Kas',
            'jumlah_pemasukan' => $pembayaran->jumlah_bayar,
            'tanggal_pemasukan' => $pembayaran->tanggal_bayar
        ]);

        return redirect()->back()->with('success', 'Pembayaran kas berhasil diterima dan dimasukkan ke data kas.');
    }

    public function tolakPembayaranAct($id) {
        $pembayaran = \App\Models\ListPembayaran::findOrFail($id);
        $pembayaran->status = 'Tolak';
        $pembayaran->save();

        return redirect()->back()->with('success', 'Pembayaran kas telah ditolak.');
    }

    // ===== Daftar Anggota Kelas =====
    public function daftarAnggotaPage() {
        $daftarAnggota = \App\Models\User::where('role', 2)->orderBy('nama_lengkap', 'asc')->get();
        return view('bendahara.daftar_anggota_kelas', compact('daftarAnggota'));
    }

    // ===== Buku Kas Kelas =====
    public function bukuKasKelasPage() {
        // Ambil semua data pemasukan dan pengeluaran
        $pemasukan = \App\Models\PemasukanKas::orderBy('tanggal_pemasukan', 'desc')->get();
        $pengeluaran = \App\Models\PengeluaranKas::orderBy('tanggal_pengeluaran', 'desc')->get();
        
        $totalPemasukan = $pemasukan->sum('jumlah_pemasukan');
        $totalPengeluaran = $pengeluaran->sum('jumlah_pengeluaran');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('bendahara.buku_kas_kelas', compact('pemasukan', 'pengeluaran', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }

    public function tambahPemasukanAct(Request $request) {
        $request->validate([
            'jenis_pemasukan' => 'required',
            'jumlah_pemasukan' => 'required|numeric|min:0',
            'tanggal_pemasukan' => 'required|date'
        ]);

        \App\Models\PemasukanKas::create([
            'jenis_pemasukan' => $request->jenis_pemasukan,
            'jumlah_pemasukan' => $request->jumlah_pemasukan,
            'tanggal_pemasukan' => $request->tanggal_pemasukan,
            'bayar_kas_id' => null // karena ini pemasukan bebas bukan dari bayar kas siswa
        ]);

        return redirect()->back()->with('success', 'Data pemasukan berhasil ditambahkan!');
    }

    public function tambahPengeluaranAct(Request $request) {
        $request->validate([
            'jenis_pengeluaran' => 'required',
            'jumlah_pengeluaran' => 'required|numeric|min:0',
            'tanggal_pengeluaran' => 'required|date'
        ]);

        \App\Models\PengeluaranKas::create([
            'jenis_pengeluaran' => $request->jenis_pengeluaran,
            'jumlah_pengeluaran' => $request->jumlah_pengeluaran,
            'tanggal_pengeluaran' => $request->tanggal_pengeluaran
        ]);

        return redirect()->back()->with('success', 'Data pengeluaran berhasil ditambahkan!');
    }

    // ===== Laporan Lanjutan =====
    public function laporanPemasukanPage(Request $request) {
        $tgl_mulai = $request->tgl_mulai ?? date('Y-m-01');
        $tgl_akhir = $request->tgl_akhir ?? date('Y-m-t');
        $jenis_pemasukan = $request->jenis_pemasukan ?? 'Semua';

        $query = \App\Models\PemasukanKas::whereBetween('tanggal_pemasukan', [$tgl_mulai, $tgl_akhir])
                    ->orderBy('tanggal_pemasukan', 'desc');

        if ($jenis_pemasukan != 'Semua') {
            $query->where('jenis_pemasukan', $jenis_pemasukan);
        }

        $laporanPemasukan = $query->get();

        return view('bendahara.laporan_pemasukan_kas', compact('laporanPemasukan', 'tgl_mulai', 'tgl_akhir', 'jenis_pemasukan'));
    }

    public function laporanPengeluaranPage(Request $request) {
        $tgl_mulai = $request->tgl_mulai ?? date('Y-m-01');
        $tgl_akhir = $request->tgl_akhir ?? date('Y-m-t');
        $jenis_pengeluaran = $request->jenis_pengeluaran ?? 'Semua';

        $query = \App\Models\PengeluaranKas::whereBetween('tanggal_pengeluaran', [$tgl_mulai, $tgl_akhir])
                    ->orderBy('tanggal_pengeluaran', 'desc');

        if ($jenis_pengeluaran != 'Semua') {
            $query->where('jenis_pengeluaran', $jenis_pengeluaran);
        }

        $laporanPengeluaran = $query->get();

        return view('bendahara.laporan_pengeluaran_kas', compact('laporanPengeluaran', 'tgl_mulai', 'tgl_akhir', 'jenis_pengeluaran'));
    }

    // ===== Notifikasi =====
    public function notifikasiPage() {
        $dataNotifikasi = \App\Models\Notifikasi::orderBy('created_at', 'desc')->get();
        return view('bendahara.kirim_notifikasi', compact('dataNotifikasi'));
    }

    public function simpanNotifikasiAct(Request $request) {
        $request->validate([
            'isi_notif' => 'required',
            'jenis_notif' => 'required',
        ]);

        $tanggal = date('Y-m-d H:i:s');

        \App\Models\Notifikasi::create([
            'isi_notif' => $request->isi_notif,
            'jenis_notif' => $request->jenis_notif,
            'tanggal_notif' => $tanggal
        ]);

        $pengirim = Auth::user();
        $penerima = \App\Models\User::where('role', 2)
            ->where('kelas_id', $pengirim->kelas_id)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        foreach ($penerima as $siswa) {
            Mail::to($siswa->email)->send(new NotifikasiMail(
                $request->jenis_notif,
                $request->isi_notif,
                $tanggal
            ));
        }

        return redirect()->back()->with('success', 'Notifikasi berhasil dikirim! Email telah dikirim ke ' . $penerima->count() . ' siswa.');
    }

    public function hapusNotifikasiAct($id) {
        \App\Models\Notifikasi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Notifikasi berhasil dihapus!');
    }
}
