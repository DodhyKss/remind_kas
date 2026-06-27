@extends('components.app', ['pageTitle' => 'Profil Saya'])

@section('content')
<div class="px-3 pt-4 pb-4">
    <div class="d-flex align-items-center justify-content-between mb-4 fade-up">
        <h5 style="font-size: 16px; font-weight: 800; color: #18283c; margin: 0;">Pengaturan Akun</h5>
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
    
    <div class="card border-0 fade-up-1 mb-4" style="background: #fff; border-radius: 20px; box-shadow: 0 4px 20px rgba(58, 110, 165, 0.05); overflow: hidden;">
        {{-- Header Profil --}}
        <div style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); padding: 30px 20px 50px; text-align: center; position: relative;">
            <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div class="rounded-circle d-inline-flex border border-4 border-white align-items-center justify-content-center bg-white" style="width: 80px; height: 80px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); position: absolute; bottom: -40px; left: 50%; transform: translateX(-50%); z-index: 2;">
                <span style="font-size: 32px; font-weight: 800; color: var(--primary);">{{ substr(Auth::user()->nama_lengkap, 0, 1) }}</span>
            </div>
        </div>
        
        <div class="card-body px-4 pt-5 pb-4">
            <div class="text-center mb-4 mt-2">
                <h6 style="font-size: 18px; font-weight: 800; color: #18283c; margin: 0;">{{ Auth::user()->nama_lengkap }}</h6>
                <p style="font-size: 13px; font-weight: 600; color: #aabfd4; margin: 0;">{{ Auth::user()->email }}</p>
            </div>

            <form action="{{ route('bendahara.profile.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #5a82a0; margin-bottom: 6px;">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="{{ Auth::user()->nama_lengkap }}" required style="font-size: 14px; font-weight: 600; color: #3d5a76; padding: 12px 14px; border: 1.5px solid #d9e8f5; border-radius: 12px; box-shadow: none;">
                </div>
                
                <div class="mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #5a82a0; margin-bottom: 6px;">NIS</label>
                    <input type="text" name="nis" class="form-control" value="{{ Auth::user()->nis }}" required style="font-size: 14px; font-weight: 600; color: #3d5a76; padding: 12px 14px; border: 1.5px solid #d9e8f5; border-radius: 12px; box-shadow: none;">
                </div>
                
                <div class="mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #5a82a0; margin-bottom: 6px;">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required style="font-size: 14px; font-weight: 600; color: #3d5a76; padding: 12px 14px; border: 1.5px solid #d9e8f5; border-radius: 12px; box-shadow: none;">
                </div>
                
                <div class="mb-4">
                    <label style="font-size: 12px; font-weight: 700; color: #5a82a0; margin-bottom: 6px;">Password <span style="font-weight: 500; font-size: 11px; color: #aabfd4;">(Isi jika ingin mengubah)</span></label>
                    <input type="text" name="password" class="form-control" value="{{ Auth::user()->password }}" style="font-size: 14px; font-weight: 600; color: #3d5a76; padding: 12px 14px; border: 1.5px solid #d9e8f5; border-radius: 12px; box-shadow: none;">
                </div>

                <div class="d-grid mt-2">
                    <button type="submit" class="btn btn-primary" style="border-radius: 12px; font-weight: 700; padding: 12px 0; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; box-shadow: 0 6px 15px rgba(58, 110, 165, 0.25);">
                        <i class="bi bi-person-check me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    {{-- Logout Button --}}
    <div class="fade-up-2">
        <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn w-100 mt-2" style="background: #fee5e5; color: #e74c3c; font-weight: 700; padding: 12px 0; border-radius: 12px; border: none;">
                <i class="bi bi-box-arrow-right me-2"></i> Keluar Akun
            </button>
        </form>
    </div>
</div>
@endsection
