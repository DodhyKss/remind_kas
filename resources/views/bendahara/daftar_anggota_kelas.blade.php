@extends('components.app', ['pageTitle' => 'Daftar Anggota Kelas'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Daftar Anggota Kelas (Siswa)</h5>
    </div>

    {{-- Tabel Anggota Kelas --}}
    <div class="card border-0 fade-up-1" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden;">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
            <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;">Data Siswa</h6>
            <span class="badge" style="background: #f0f6fc; color: #5a82a0; font-weight: 700; border-radius: 6px;">
                Total: {{ $daftarAnggota->count() }} Anggota
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless mb-0" style="font-size: 13px; white-space: nowrap;">
                    <thead style="background: #f8fbfe; border-bottom: 1px solid #f0f6fc;">
                        <tr>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Nama Lengkap</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">NIS</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Email</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Password</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarAnggota as $anggota)
                            <tr style="border-bottom: 1px solid #f0f6fc;">
                                <td style="font-weight: 700; color: #18283c; padding: 14px 16px; vertical-align: middle;">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2" style="width: 32px; height: 32px; background: #e0f0fb; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                            {{ strtoupper(substr($anggota->nama_lengkap, 0, 1)) }}
                                        </div>
                                        {{ $anggota->nama_lengkap }}
                                    </div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: #3d5a76;">{{ $anggota->nis ?? '-' }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: #3d5a76;">{{ $anggota->email }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 500; color: #aabfd4; font-family: monospace; font-size: 11px; max-width: 150px; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $anggota->password }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 30px; font-weight: 600; color: #aabfd4;">Belum ada anggota kelas (siswa) terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
