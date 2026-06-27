@extends('components.app', ['pageTitle' => 'Kirim Notifikasi'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-4 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Kelola Notifikasi</h5>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; font-size: 13px; font-weight: 600;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; font-size: 13px; font-weight: 600;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row g-4 mb-4">
        {{-- Form Kirim Notif --}}
        <div class="col-12 col-md-5 fade-up-1">
            <div class="card border-0" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-header bg-transparent" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
                    <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;"><i class="bi bi-send text-primary me-2"></i>Buat Notifikasi Baru</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('bendahara.notifikasi.simpan') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Jenis Notifikasi</label>
                            <select name="jenis_notif" class="form-select" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;">
                                <option value="" disabled selected>Pilih Jenis Notifikasi</option>
                                <option value="Info">Info Umum</option>
                                <option value="Peringatan">Peringatan / Tagihan</option>
                                <option value="Pengumuman">Pengumuman Penting</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Pesan / Isi Notifikasi</label>
                            <textarea name="isi_notif" class="form-control" rows="4" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;" placeholder="Tulis notifikasi di sini..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" style="border-radius: 10px; font-weight: 600; padding: 10px; font-size: 13px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none;"><i class="bi bi-paperclip me-1"></i>Kirim Notifikasi</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Tabel Riwayat Notif --}}
        <div class="col-12 col-md-7 fade-up-2">
            <div class="card border-0" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden; height: 100%;">
                <div class="card-header bg-transparent d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
                    <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;">Riwayat Notifikasi</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0" style="font-size: 13px; white-space: nowrap;">
                            <thead style="background: #f8fbfe; border-bottom: 1px solid #f0f6fc;">
                                <tr>
                                    <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px; width: 20%;">Tanggal & Jenis</th>
                                    <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px; width: 60%;">Isi Pesan</th>
                                    <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px; width: 20%; text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dataNotifikasi as $notif)
                                    <tr style="border-bottom: 1px solid #f0f6fc;">
                                        <td style="padding: 14px 16px; vertical-align: middle;">
                                            <div style="font-size: 11px; color: #aabfd4; font-weight: 600; margin-bottom: 4px;">{{ \Carbon\Carbon::parse($notif->tanggal_notif)->format('d M Y H:i') }}</div>
                                            <span class="badge" style="background: {{ $notif->jenis_notif == 'Peringatan' ? '#fdeced; color: #dc3545;' : ($notif->jenis_notif == 'Pengumuman' ? '#fff3cd; color: #ffc107;' : '#e0f0fb; color: var(--primary);') }} border-radius: 6px; padding: 4px 8px;">
                                                {{ $notif->jenis_notif }}
                                            </span>
                                        </td>
                                        <td style="padding: 14px 16px; vertical-align: middle;">
                                            <div style="font-weight: 600; color: #3d5a76; white-space: normal; line-height: 1.4;">{{ $notif->isi_notif }}</div>
                                        </td>
                                        <td style="padding: 14px 16px; vertical-align: middle; text-align:center;">
                                            <form action="{{ route('bendahara.notifikasi.hapus', $notif->notifikasi_id) }}" method="POST" style="margin: 0; display: inline-block;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px; padding: 6px 10px;" onclick="return confirm('Apakah Anda yakin ingin menghapus notifikasi ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; padding: 30px; font-weight: 600; color: #aabfd4;">Belum ada notifikasi yang dibuat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
