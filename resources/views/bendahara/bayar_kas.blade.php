@extends('components.app', ['pageTitle' => 'Riwayat Pembayaran Kas'])

@section('content')
<div class="px-3 pt-4 pb-2">
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Status Kas</h5>
    </div>
    
    {{-- Filter Form --}}
    <div class="card border-0 mb-4 fade-up-1" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
        <div class="card-body p-3">
            <form action="{{ route('bendahara.bayar-kas.page') }}" method="GET" class="row g-2">
                <div class="col-6">
                    <select name="bulan" class="form-select" style="font-size: 13px; font-weight: 600; color: #3d5a76; border: 1.5px solid #d9e8f5; border-radius: 10px; box-shadow: none; outline: none;" onchange="this.form.submit()">
                        @php
                            $namaBulan = ['1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April', '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus', '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
                        @endphp
                        @foreach($namaBulan as $num => $nama)
                            @php $valueBulan = sprintf('%02d', $num); @endphp
                            <option value="{{ $valueBulan }}" {{ $bulan == $valueBulan ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select name="tahun" class="form-select" style="font-size: 13px; font-weight: 600; color: #3d5a76; border: 1.5px solid #d9e8f5; border-radius: 10px; box-shadow: none; outline: none;" onchange="this.form.submit()">
                        @for($t=date('Y'); $t>=date('Y')-3; $t--)
                            <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endfor
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Status Pembayaran --}}
    <div class="card border-0 fade-up-2" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden;">
        <div class="card-header bg-transparent" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
            <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;">Rincian {{ $namaBulan[(int)$bulan] }} {{ $tahun }}</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless mb-0" style="font-size: 13px; white-space: nowrap;">
                    <thead style="background: #f8fbfe; border-bottom: 1px solid #f0f6fc;">
                        <tr>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Minggu</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Nominal</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Tanggal Bayar</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($m = 1; $m <= 4; $m++)
                            @php
                                $bayar = $getDataBayarUser->firstWhere('minggu', (string)$m);
                            @endphp
                            <tr style="border-bottom: 1px solid #f0f6fc;">
                                <td style="font-weight: 600; color: #18283c; padding: 14px 16px; vertical-align: middle;">Ke-{{ $m }}</td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    @if($bayar)
                                        <span style="font-weight: 700; color: #3d5a76;">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</span>
                                    @else
                                        <span style="color: #aabfd4; font-weight: 600;">-</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    @if($bayar)
                                        <span style="color: #5a82a0; font-weight: 500;">{{ date('d-m-Y', strtotime($bayar->tanggal_bayar)) }}</span>
                                    @else
                                        <span style="color: #aabfd4; font-weight: 600;">-</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    @if($bayar)
                                        <span class="badge" style="background: #e0f0fb; color: var(--primary); padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 11px;">Sudah Lunas</span>
                                    @else
                                        <span class="badge" style="background: #fee5e5; color: #e74c3c; padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 11px;">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
