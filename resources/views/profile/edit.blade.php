@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="page-content">
    <div class="page-header">
        <a href="{{ route('profile.show') }}" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#1E293B;border-radius:10px;text-decoration:none;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <span class="page-header-title">Edit Profil</span>
    </div>

    <div style="padding:20px;">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PATCH')

            {{-- Avatar --}}
            <div style="text-align:center;margin-bottom:24px;">
                <label for="avatar-input" style="cursor:pointer;display:inline-block;">
                    <div style="width:80px;height:80px;border-radius:50%;background:#1E293B;border:3px solid rgba(34,197,94,0.3);margin:0 auto 8px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                        @if($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" id="avatar-preview" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <img id="avatar-preview" style="width:100%;height:100%;object-fit:cover;display:none;">
                            <svg id="avatar-placeholder" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/></svg>
                        @endif
                    </div>
                    <span style="color:#22C55E;font-size:13px;font-weight:600;">Ubah foto</span>
                </label>
                <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display:none;" onchange="previewAvatar(this)">
            </div>

            <div class="input-group">
                <label class="input-label">Nama Lengkap</label>
                <input class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')<p style="color:#F87171;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
            </div>

            <div class="input-group">
                <label class="input-label">Email</label>
                <input class="input" type="email" value="{{ $user->email }}" disabled style="opacity:0.5;cursor:not-allowed;">
            </div>

            <div class="input-group" style="margin-bottom:28px;">
                <label class="input-label">No. Handphone</label>
                <input class="input" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08XXXXXXXXXX">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Simpan Perubahan</button>
        </form>

        <div style="margin-top:24px;">
            <div class="divider"></div>
            <h3 style="font-size:15px;font-weight:700;color:white;margin:0 0 16px;">Ubah Password</h3>
            <form method="POST" action="{{ route('profile.change-password') }}">
                @csrf
                <div class="input-group">
                    <label class="input-label">Password Saat Ini</label>
                    <input class="input" type="password" name="current_password" placeholder="••••••••" required>
                    @error('current_password')<p style="color:#F87171;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                </div>
                <div class="input-group">
                    <label class="input-label">Password Baru</label>
                    <input class="input" type="password" name="password" placeholder="Min. 8 karakter" required>
                </div>
                <div class="input-group" style="margin-bottom:20px;">
                    <label class="input-label">Konfirmasi Password Baru</label>
                    <input class="input" type="password" name="password_confirmation" placeholder="Ulangi password baru" required>
                </div>
                <button type="submit" class="btn btn-secondary btn-full">Ubah Password</button>
            </form>
        </div>
    </div>
</div>

<x-bottom-nav />

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('avatar-preview');
            const placeholder = document.getElementById('avatar-placeholder');
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
