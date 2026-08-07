@extends('components.app', ['pageTitle' => 'Profil Admin'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Profil Saya</h5>
        <span class="badge" style="background: #fde3c8; color: #b34d00; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 11px;">
            <i class="bi bi-shield-lock me-1"></i> Admin
        </span>
    </div>

    <div class="text-center mb-4 fade-up-1">
        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 84px; height: 84px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #fff; font-size: 32px; font-weight: 800; box-shadow: 0 10px 30px rgba(58, 110, 165, 0.25);">
            {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}
        </div>
        <h5 style="font-weight: 800; color: #18283c; margin: 12px 0 2px;">{{ Auth::user()->nama_lengkap }}</h5>
        <p style="font-size: 12px; color: #5a82a0; font-weight: 600;">{{ Auth::user()->nis }}</p>
    </div>

    <div class="card border-0 fade-up-2" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05);">
        <div class="card-body p-4">
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="{{ Auth::user()->nama_lengkap }}" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">NIS</label>
                    <input type="text" name="nis" class="form-control" value="{{ Auth::user()->nis }}" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size: 12px; font-weight: 700; color: #5a82a0;">Password Baru <span style="font-weight: 500; font-size: 11px; color: #aabfd4;">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" style="border: 1.5px solid #d9e8f5; border-radius: 12px; padding: 10px 14px; font-size: 14px; box-shadow: none;">
                </div>
                <button type="submit" class="btn btn-primary w-100" style="border-radius: 12px; font-weight: 700; padding: 12px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none;">
                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
