@extends('components.app', ['pageTitle' => 'Buku Kas Kelas'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-4 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Buku Kas Kelas</h5>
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

    {{-- Ringkasan Saldo --}}
    <div class="row g-3 mb-4 fade-up-1">
        <div class="col-12 col-md-4">
            <div class="card border-0" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 18px; color: #fff;">
                <div class="card-body p-4">
                    <p style="font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 4px;">Saldo Kas Saat Ini</p>
                    <h3 style="font-weight: 800; margin: 0;">Rp {{ number_format($saldo, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-2">
                        <div style="width: 32px; height: 32px; border-radius: 10px; background: rgba(40, 167, 69, 0.1); color: #28a745; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                            <i class="bi bi-arrow-down-left"></i>
                        </div>
                        <p style="font-size: 12px; font-weight: 700; color: #5a82a0; margin: 0;">Total Pemasukan</p>
                    </div>
                    <h5 style="font-weight: 800; color: #18283c; margin: 0;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-2">
                        <div style="width: 32px; height: 32px; border-radius: 10px; background: rgba(220, 53, 69, 0.1); color: #dc3545; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                        <p style="font-size: 12px; font-weight: 700; color: #5a82a0; margin: 0;">Total Pengeluaran</p>
                    </div>
                    <h5 style="font-weight: 800; color: #18283c; margin: 0;">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4" style="margin-bottom: 24px;">
        {{-- Form Pemasukan --}}
        <div class="col-12 col-md-6 fade-up-2">
            <div class="card border-0" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-header bg-transparent" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
                    <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;"><i class="bi bi-plus-circle text-success me-2"></i>Input Pemasukan Kas</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('bendahara.buku-kas.pemasukan.act') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Jenis Pemasukan / Keterangan</label>
                            <select name="jenis_pemasukan" class="form-select" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;">
                                <option value="" disabled selected>Pilih Jenis Pemasukan</option>
                                <option value="Kas">Kas</option>
                                <option value="Denda">Denda</option>
                                <option value="Donasi">Donasi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Jumlah (Rp)</label>
                            <input type="number" name="jumlah_pemasukan" class="form-control" min="0" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;">
                        </div>
                        <div class="mb-4">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Tanggal</label>
                            <input type="date" name="tanggal_pemasukan" class="form-control" value="{{ date('Y-m-d') }}" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;">
                        </div>
                        <button type="submit" class="btn btn-success w-100" style="border-radius: 10px; font-weight: 600; padding: 10px; font-size: 13px; background: linear-gradient(135deg, #28a745, #218838); border: none;">Simpan Pemasukan</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Form Pengeluaran --}}
        <div class="col-12 col-md-6 fade-up-2">
            <div class="card border-0" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
                <div class="card-header bg-transparent" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
                    <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;"><i class="bi bi-dash-circle text-danger me-2"></i>Input Pengeluaran Kas</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('bendahara.buku-kas.pengeluaran.act') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Jenis Pengeluaran / Keterangan</label>
                            <select name="jenis_pengeluaran" class="form-select" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;">
                                <option value="" disabled selected>Pilih Jenis Pengeluaran</option>
                                <option value="Fotocopy">Fotocopy</option>
                                <option value="Kebersihan">Kebersihan</option>
                                <option value="Perlengkapan Kelas">Perlengkapan Kelas</option>
                                <option value="Kegiatan / Acara">Kegiatan / Acara</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Jumlah (Rp)</label>
                            <input type="number" name="jumlah_pengeluaran" class="form-control" min="0" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;">
                        </div>
                        <div class="mb-4">
                            <label style="font-size: 12px; font-weight: 700; color: #3d5a76; margin-bottom: 6px;">Tanggal</label>
                            <input type="date" name="tanggal_pengeluaran" class="form-control" value="{{ date('Y-m-d') }}" required style="font-size: 13px; border-radius: 10px; border: 1.5px solid #d9e8f5; padding: 10px 14px;">
                        </div>
                        <button type="submit" class="btn btn-danger w-100" style="border-radius: 10px; font-weight: 600; padding: 10px; font-size: 13px; background: linear-gradient(135deg, #dc3545, #c82333); border: none;">Simpan Pengeluaran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
