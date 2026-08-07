@extends('components.app', ['pageTitle' => 'Manajemen Siswa'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Manajemen Siswa</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah" style="border-radius: 10px; font-weight: 600; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; padding: 8px 14px;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Siswa
        </button>
    </div>

    {{-- Filter Kelas --}}
    <form method="GET" action="{{ route('admin.siswa.page') }}" class="mb-3 fade-up-1">
        <div class="input-group" style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
            <select name="kelas_id" class="form-select" style="border: none; font-size: 13px; font-weight: 600; color: #3d5a76; padding: 10px 14px;">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $kelas)
                    <option value="{{ $kelas->kelas_id }}" @if(request('kelas_id') == $kelas->kelas_id) selected @endif>{{ $kelas->nama_kelas }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #fff; font-weight: 700; font-size: 13px;">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
        </div>
    </form>

    <div class="card border-0 fade-up-2" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden;">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f0f6fc; padding: 14px 16px;">
            <h6 style="font-size: 14px; font-weight: 700; color: #18283c; margin: 0;">Data Siswa</h6>
            <span class="badge" style="background: #f0f6fc; color: #5a82a0; font-weight: 700; border-radius: 6px;">
                Total: {{ $daftarSiswa->count() }} Siswa
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless mb-0" style="font-size: 13px; white-space: nowrap;">
                    <thead style="background: #f8fbfe; border-bottom: 1px solid #f0f6fc;">
                        <tr>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Nama Lengkap</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">NIS</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Kelas</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Email</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px;">Password</th>
                            <th style="font-weight: 700; color: #5a82a0; padding: 12px 16px; text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarSiswa as $siswa)
                            <tr style="border-bottom: 1px solid #f0f6fc;">
                                <td style="font-weight: 700; color: #18283c; padding: 14px 16px; vertical-align: middle;">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2" style="width: 32px; height: 32px; background: #fdeee0; color: #e67e22; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                            {{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}
                                        </div>
                                        {{ $siswa->nama_lengkap }}
                                    </div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: #3d5a76;">{{ $siswa->nis }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <span class="badge" style="background: #e0f0fb; color: var(--primary); padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 11px;">{{ $siswa->kelas->nama_kelas ?? '-' }}</span>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 500; color: #5a82a0;">{{ $siswa->email }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: #3d5a76; font-family: monospace;">{{ $siswa->password }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; text-align:center;">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-primary btn-edit" style="border-radius: 8px; font-weight: 600; font-size: 11px; padding: 6px 12px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none;"
                                                data-id="{{ $siswa->id }}"
                                                data-nama="{{ $siswa->nama_lengkap }}"
                                                data-nis="{{ $siswa->nis }}"
                                                data-kelas="{{ $siswa->kelas_id }}"
                                                data-email="{{ $siswa->email }}">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </button>
                                        <form action="{{ route('admin.siswa.hapus', $siswa->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus siswa {{ $siswa->nama_lengkap }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 8px; font-weight: 600; font-size: 11px; padding: 6px 12px; background: linear-gradient(135deg, #dc3545, #c82333); border: none;">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 30px; font-weight: 600; color: #aabfd4;">Belum ada siswa terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah/Edit Siswa --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.siswa.tambah') }}" method="POST" id="formSiswa">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="inputNama" class="form-control" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                    </div>
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">NIS</label>
                        <input type="text" name="nis" id="inputNis" class="form-control" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                    </div>
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Kelas</label>
                        <select name="kelas_id" id="inputKelas" class="form-select" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                            <option value="" disabled selected>Pilih Kelas...</option>
                            @foreach($daftarKelas as $kelas)
                                <option value="{{ $kelas->kelas_id }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Email</label>
                        <input type="email" name="email" id="inputEmail" class="form-control" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                    </div>
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Password <span style="font-weight: 500; font-size: 11px; color: #aabfd4;">(kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" id="inputPassword" class="form-control" style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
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

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var form = document.getElementById('formSiswa');
            form.action = '/admin/siswa/update/' + btn.dataset.id;
            document.getElementById('modalTitle').textContent = 'Edit Siswa';
            document.getElementById('inputNama').value = btn.dataset.nama;
            document.getElementById('inputNis').value = btn.dataset.nis;
            document.getElementById('inputKelas').value = btn.dataset.kelas;
            document.getElementById('inputEmail').value = btn.dataset.email;
            document.getElementById('inputPassword').value = '';
        });
    });

    document.getElementById('modalTambah').addEventListener('show.bs.modal', function(e) {
        if (e.relatedTarget && e.relatedTarget.textContent.indexOf('Tambah') !== -1) {
            document.getElementById('modalTitle').textContent = 'Tambah Siswa';
            var form = document.getElementById('formSiswa');
            form.action = '/admin/siswa/tambah';
            document.getElementById('inputNama').value = '';
            document.getElementById('inputNis').value = '';
            document.getElementById('inputKelas').value = '';
            document.getElementById('inputEmail').value = '';
            document.getElementById('inputPassword').value = '';
        }
    });
</script>
@endpush
