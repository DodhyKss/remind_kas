@extends('components.app', ['pageTitle' => 'Laporan Pembayaran Kas'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Laporan Kas Anda</h5>
        <button onclick="window.print()" class="btn btn-primary d-print-none" style="border-radius: 10px; font-weight: 600; font-size: 12px; padding: 7px 14px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; box-shadow: 0 4px 12px rgba(58, 110, 165, 0.2);">
            <i class="bi bi-printer me-1"></i> Cetak PDF
        </button>
    </div>
    
    {{-- Filter Form --}}
    <div class="card border-0 mb-4 fade-up-1 d-print-none" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
        <div class="card-body p-3">
            <form action="{{ route('bendahara.laporan-pembayaran-kas.page') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-5">
                    <label style="font-size: 11px; font-weight: 700; color: #aabfd4; margin-bottom: 4px; display: block;">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ $tgl_mulai }}" style="font-size: 13px; font-weight: 600; color: #3d5a76; border: 1.5px solid #d9e8f5; border-radius: 10px; box-shadow: none; outline: none;">
                </div>
                <div class="col-5">
                    <label style="font-size: 11px; font-weight: 700; color: #aabfd4; margin-bottom: 4px; display: block;">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="{{ $tgl_akhir }}" style="font-size: 13px; font-weight: 600; color: #3d5a76; border: 1.5px solid #d9e8f5; border-radius: 10px; box-shadow: none; outline: none;">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary w-100" style="border-radius: 10px; font-weight: 600; padding: 10px 0; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none;"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Status Pembayaran --}}
    <div class="card border-0 fade-up-2" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden;">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
            <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;">{{ date('d/m/Y', strtotime($tgl_mulai)) }} - {{ date('d/m/Y', strtotime($tgl_akhir)) }}</h6>
            <span class="badge" style="background: #f0f6fc; color: #5a82a0; font-weight: 700; border-radius: 6px;">
                Total: {{ $laporanBayar->count() }} Data
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless mb-0" style="font-size: 13px; white-space: nowrap;">
                    <thead style="background: #f8fbfe; border-bottom: 1px solid #f0f6fc;">
                        <tr>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Minggu/Tanggal</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Nominal</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px; text-align:right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporanBayar as $bayar)
                            <tr style="border-bottom: 1px solid #f0f6fc;">
                                <td style="font-weight: 700; color: #18283c; padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-size: 13px;">Minggu Ke-{{ $bayar->minggu }}</div>
                                    <div style="font-size: 11px; color: #aabfd4; font-weight: 600; margin-top:2px;"><i class="bi bi-calendar-check me-1"></i>{{ date('d M Y', strtotime($bayar->tanggal_bayar)) }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 700; color: #3d5a76;">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; text-align:right;">
                                    <span class="badge" style="background: #e0f0fb; color: var(--primary); padding: 6px 10px; border-radius: 8px; font-weight: 700; font-size: 11px;"><i class="bi bi-check-circle-fill me-1"></i> Lunas</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 30px; font-weight: 600; color: #aabfd4;">Belum ada riwayat pembayaran di rentang ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body { background: #fff !important; }
        .sidebar, .top-nav, .bottom-nav, .fade-up-1, .d-print-none { display: none !important; }
        .main-area { padding: 0 !important; margin: 0 !important; overflow: visible !important; }
        .card { box-shadow: none !important; border: 1px solid #f0f6fc !important; border-radius: 12px !important; }
        .fade-up, .fade-up-2 { animation: none !important; opacity: 1 !important; transform: none !important; }
    }
</style>
@endpush
