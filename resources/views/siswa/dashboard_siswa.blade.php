@extends('components.app', ['pageTitle' => 'Dashboard Kas'])

@section('content')
<div class="px-3 pt-3 pb-4">
    
    {{-- MANTAP: Header Sapaan Personal --}}
    <div class="d-flex align-items-center justify-content-between mb-4 fade-up">
        <div>
            <h4 style="font-size: 20px; font-weight: 800; color: #18283c; margin: 0; letter-spacing: -0.5px;">Halo, {{ explode(' ', Auth::user()->nama_lengkap)[0] }}! <span style="display:inline-block; animation: wave 2.5s infinite; transform-origin: 70% 70%;">👋</span></h4>
            <p style="font-size: 13px; color: #5a82a0; margin: 2px 0 0; font-weight: 500;">Pantau terus pembayaran kas kelasmu.</p>
        </div>
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #e0f0fb; color: var(--primary); font-size: 18px; font-weight: 800;">
            {{ substr(Auth::user()->nama_lengkap, 0, 1) }}
        </div>
    </div>

    {{-- CARD: TOTAL KAS PRIBADI --}}
    <div class="card border-0 mb-4 fade-up-1" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 20px; box-shadow: 0 10px 30px rgba(58, 110, 165, 0.25); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -30px; right: -20px; width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -40px; right: 40px; width: 80px; height: 80px; background: rgba(255,255,255,0.08); border-radius: 50%;"></div>
        
        <div class="card-body p-4 position-relative z-index-1">
            <div class="d-flex align-items-center mb-1">
                <i class="bi bi-wallet2 text-white opacity-75 me-2" style="font-size: 14px;"></i>
                <span class="text-white opacity-75" style="font-size: 13px; font-weight: 600;">Total Kas Yang Anda Bayarkan</span>
            </div>
            <h2 class="text-white" style="font-size: 28px; font-weight: 800; margin: 0; letter-spacing: -0.5px;">Rp {{ number_format($totalKasPribadi, 0, ',', '.') }}</h2>
            
            <div class="mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.15);">
                <a href="{{ route('siswa.bayar-kas.page') }}" class="text-white text-decoration-none" style="font-size: 12px; font-weight: 600;">
                    Lihat Riwayat <i class="bi bi-chevron-right ms-1" style="font-size:10px;"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- STATISTIK KAS KELAS --}}
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up-2">
        <h5 style="font-size: 15px; font-weight: 800; color: #18283c; margin: 0;">Transparansi Kas Kelas</h5>
    </div>
    
    <div class="row g-3 fade-up-3 mb-4">
        {{-- Saldo Saat Ini --}}
        <div class="col-12">
            <div class="card border-0" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background: #e0f0fb; color: var(--primary);">
                        <i class="bi bi-safe2" style="font-size: 22px;"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: #aabfd4; margin-bottom: 2px;">Saldo Kas Tersedia</div>
                        <div style="font-size: 18px; font-weight: 800; color: #18283c;">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Pemasukan Total --}}
        <div class="col-6">
            <div class="card border-0 h-100" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-body p-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 36px; height: 36px; background: #eafbee; color: #2ecc71;">
                        <i class="bi bi-arrow-down-left" style="font-size: 18px;"></i>
                    </div>
                    <div style="font-size: 11px; font-weight: 700; color: #aabfd4; margin-bottom: 2px;">Total Pemasukan</div>
                    <div style="font-size: 14px; font-weight: 800; color: #2ecc71;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        
        {{-- Pengeluaran Total --}}
        <div class="col-6">
            <div class="card border-0 h-100" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-body p-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 36px; height: 36px; background: #fee5e5; color: #e74c3c;">
                        <i class="bi bi-arrow-up-right" style="font-size: 18px;"></i>
                    </div>
                    <div style="font-size: 11px; font-weight: 700; color: #aabfd4; margin-bottom: 2px;">Total Pengeluaran</div>
                    <div style="font-size: 14px; font-weight: 800; color: #e74c3c;">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    @keyframes wave {
        0% { transform: rotate( 0.0deg) }
        10% { transform: rotate(14.0deg) }  
        20% { transform: rotate(-8.0deg) }
        30% { transform: rotate(14.0deg) }
        40% { transform: rotate(-4.0deg) }
        50% { transform: rotate(10.0deg) }
        60% { transform: rotate( 0.0deg) }
        100% { transform: rotate( 0.0deg) }
    }
</style>
@endpush