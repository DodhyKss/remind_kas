@extends('components.app', ['pageTitle' => 'Dashboard Admin'])

@section('content')
<div class="px-3 pt-3 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-4 fade-up">
        <div>
            <h4 style="font-size: 20px; font-weight: 800; color: #18283c; margin: 0; letter-spacing: -0.5px;">Halo, {{ explode(' ', Auth::user()->nama_lengkap)[0] }}! 👋</h4>
            <p style="font-size: 13px; color: #5a82a0; margin: 2px 0 0; font-weight: 500;">Kelola data kelas, bendahara, dan siswa di sini.</p>
        </div>
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #e0f0fb; color: var(--primary); font-size: 18px; font-weight: 800;">
            {{ substr(Auth::user()->nama_lengkap, 0, 1) }}
        </div>
    </div>

    {{-- Statistik Utama --}}
    <div class="row g-3 fade-up-1 mb-3">
        <div class="col-4">
            <div class="card border-0 h-100" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 16px; box-shadow: 0 8px 22px rgba(58, 110, 165, 0.22);">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px; background: rgba(255,255,255,0.15); color: #fff;">
                        <i class="bi bi-diagram-3" style="font-size: 18px;"></i>
                    </div>
                    <div style="font-size: 22px; font-weight: 800; color: #fff;">{{ $totalKelas }}</div>
                    <div style="font-size: 11px; font-weight: 600; color: rgba(255,255,255,0.75);">Kelas</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 h-100" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px; background: #e0f0fb; color: var(--primary);">
                        <i class="bi bi-people" style="font-size: 18px;"></i>
                    </div>
                    <div style="font-size: 22px; font-weight: 800; color: #18283c;">{{ $totalSiswa }}</div>
                    <div style="font-size: 11px; font-weight: 600; color: #aabfd4;">Siswa</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 h-100" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px; background: #eafbee; color: #2ecc71;">
                        <i class="bi bi-person-badge" style="font-size: 18px;"></i>
                    </div>
                    <div style="font-size: 22px; font-weight: 800; color: #18283c;">{{ $totalBendahara }}</div>
                    <div style="font-size: 11px; font-weight: 600; color: #aabfd4;">Bendahara</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik Kas Kelas --}}
    <h5 style="font-size: 15px; font-weight: 800; color: #18283c; margin: 0 0 10px;" class="fade-up-2">Transparansi Kas</h5>
    <div class="row g-3 fade-up-3">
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
        <div class="col-12">
            <div class="card border-0" style="background: linear-gradient(135deg, #2d5580, #3A6EA5 70%); border-radius: 16px; box-shadow: 0 10px 30px rgba(58, 110, 165, 0.25);">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background: rgba(255,255,255,0.15); color: #fff;">
                        <i class="bi bi-safe2" style="font-size: 22px;"></i>
                    </div>
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.7); margin-bottom: 2px;">Saldo Kas Tersedia</div>
                        <div style="font-size: 18px; font-weight: 800; color: #fff;">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Cepat --}}
    <h5 style="font-size: 15px; font-weight: 800; color: #18283c; margin: 20px 0 10px;" class="fade-up-2">Kelola Data</h5>
    <div class="row g-3 fade-up-3">
        <div class="col-4">
            <a href="{{ route('admin.kelas.page') }}" class="text-decoration-none">
                <div class="card border-0 h-100 text-center" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                    <div class="card-body p-3">
                        <i class="bi bi-diagram-3" style="font-size: 24px; color: var(--primary);"></i>
                        <div style="font-size: 12px; font-weight: 700; color: #18283c; margin-top: 8px;">Kelas</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-4">
            <a href="{{ route('admin.bendahara.page') }}" class="text-decoration-none">
                <div class="card border-0 h-100 text-center" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                    <div class="card-body p-3">
                        <i class="bi bi-person-badge" style="font-size: 24px; color: #2ecc71;"></i>
                        <div style="font-size: 12px; font-weight: 700; color: #18283c; margin-top: 8px;">Bendahara</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-4">
            <a href="{{ route('admin.siswa.page') }}" class="text-decoration-none">
                <div class="card border-0 h-100 text-center" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                    <div class="card-body p-3">
                        <i class="bi bi-people" style="font-size: 24px; color: #e67e22;"></i>
                        <div style="font-size: 12px; font-weight: 700; color: #18283c; margin-top: 8px;">Siswa</div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
