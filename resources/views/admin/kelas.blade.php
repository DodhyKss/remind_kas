@extends('components.app', ['pageTitle' => 'Manajemen Kelas'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Manajemen Kelas</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKelas" style="border-radius: 10px; font-weight: 600; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; padding: 8px 14px;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
        </button>
    </div>

    <div class="card border-0 fade-up-1" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden;">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
            <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;">Data Kelas</h6>
            <span class="badge" style="background: #f0f6fc; color: #5a82a0; font-weight: 700; border-radius: 6px;">
                Total: {{ $daftarKelas->count() }} Kelas
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless mb-0" style="font-size: 13px; white-space: nowrap;">
                    <thead style="background: #f8fbfe; border-bottom: 1px solid #f0f6fc;">
                        <tr>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">No</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Nama Kelas</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Jumlah Siswa</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px; text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarKelas as $index => $kelas)
                            <tr style="border-bottom: 1px solid #f0f6fc;">
                                <td style="padding: 14px 16px; vertical-align: middle; font-weight: 600; color: #3d5a76;">{{ $index + 1 }}</td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2" style="width: 32px; height: 32px; background: #e0f0fb; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                            <i class="bi bi-diagram-3" style="font-size: 14px;"></i>
                                        </div>
                                        <span style="font-weight: 700; color: #18283c;">{{ $kelas->nama_kelas }}</span>
                                    </div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <span class="badge" style="background: #e0f0fb; color: var(--primary); padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 11px;">{{ $kelas->siswa_count }} Siswa</span>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; text-align:center;">
                                    <form action="{{ route('admin.kelas.hapus', $kelas->kelas_id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus kelas {{ $kelas->nama_kelas }}?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 8px; font-weight: 600; font-size: 11px; padding: 6px 12px; background: linear-gradient(135deg, #dc3545, #c82333); border: none;">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 30px; font-weight: 600; color: #aabfd4;">Belum ada kelas terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Kelas --}}
<div class="modal fade" id="modalTambahKelas" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.kelas.tambah') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: VIII SAINS 2" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600;">Batal</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px; font-weight: 600; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
