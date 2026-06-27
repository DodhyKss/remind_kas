@extends('components.app', ['pageTitle' => 'Daftar Pembayaran Kas'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Daftar Pembayaran Menunggu Persetujuan</h5>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; font-size: 13px; font-weight: 600;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; font-size: 13px; font-weight: 600;">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Tabel Status Pembayaran --}}
    <div class="card border-0 fade-up-1" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden;">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
            <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;">Data Pembayaran Kas</h6>
            <span class="badge" style="background: #f0f6fc; color: #5a82a0; font-weight: 700; border-radius: 6px;">
                Total: {{ $daftarPembayaran->count() }} Data
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless mb-0" style="font-size: 13px; white-space: nowrap;">
                    <thead style="background: #f8fbfe; border-bottom: 1px solid #f0f6fc;">
                        <tr>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Nama Siswa</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Minggu/Tanggal</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Nominal</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px; text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarPembayaran as $bayar)
                            <tr style="border-bottom: 1px solid #f0f6fc;">
                                <td style="font-weight: 700; color: #18283c; padding: 14px 16px; vertical-align: middle;">
                                    {{ $bayar->user->nama_lengkap ?? 'Unknown' }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-size: 13px; font-weight: 700; color: #18283c;">Minggu Ke-{{ $bayar->minggu }}</div>
                                    <div style="font-size: 11px; color: #aabfd4; font-weight: 600; margin-top:2px;"><i class="bi bi-calendar-check me-1"></i>{{ date('d M Y', strtotime($bayar->tanggal_bayar)) }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 700; color: #3d5a76;">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; text-align:center;">
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ route('bendahara.bayar-kas.terima', $bayar->list_pembayaran_id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" style="border-radius: 8px; font-weight: 600; font-size: 11px; padding: 6px 12px; background: linear-gradient(135deg, #28a745, #218838); border: none;" onclick="return confirm('Terima pembayaran ini?')">
                                                <i class="bi bi-check-circle me-1"></i> Terima
                                            </button>
                                        </form>
                                        <form action="{{ route('bendahara.bayar-kas.tolak', $bayar->list_pembayaran_id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 8px; font-weight: 600; font-size: 11px; padding: 6px 12px; background: linear-gradient(135deg, #dc3545, #c82333); border: none;" onclick="return confirm('Tolak pembayaran ini?')">
                                                <i class="bi bi-x-circle me-1"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 30px; font-weight: 600; color: #aabfd4;">Belum ada pembayaran yang tertunda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
