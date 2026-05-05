@extends('layouts.admin')

@section('title', 'Edit Lapangan')

@section('content')

<div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:28px;max-width:860px;">

    <form method="POST" action="{{ route('admin.courts.update', $court) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        {{-- == INFORMASI DASAR == --}}
        <h3 style="font-size:14px;font-weight:700;color:#22C55E;margin:0 0 16px;text-transform:uppercase;letter-spacing:0.05em;">Informasi Dasar</h3>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Nama / Judul Lapangan <span style="color:#EF4444;">*</span></label>
                <input class="input" type="text" name="name" value="{{ old('name', $court->name) }}" required placeholder="Contoh: Padel Court A">
                @error('name')<p style="color:#F87171;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
            </div>
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Jenis Lapangan <span style="color:#EF4444;">*</span></label>
                <select name="type" class="input" style="appearance:auto;">
                    @foreach(['Indoor','Outdoor','Semi Indoor'] as $t)
                        <option value="{{ $t }}" {{ old('type', $court->type) == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="input-group" style="margin-bottom:20px;">
            <label class="input-label">Deskripsi Lapangan</label>
            <textarea class="input" name="description" rows="4" placeholder="Tuliskan fasilitas, kondisi, atau informasi tambahan lapangan...">{{ old('description', $court->description) }}</textarea>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Lokasi / Area</label>
                <input class="input" type="text" name="location" value="{{ old('location', $court->location) }}" placeholder="Contoh: Area A, Gedung Utama">
            </div>
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Harga per Jam (Rp) <span style="color:#EF4444;">*</span></label>
                <input class="input" type="number" name="price_per_hour" value="{{ old('price_per_hour', (int)$court->price_per_hour) }}" min="1000" step="1000" required placeholder="150000">
                @error('price_per_hour')<p style="color:#F87171;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:24px;">
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Rating Awal (1–5)</label>
                <input class="input" type="number" name="rating" step="0.1" min="1" max="5" value="{{ old('rating', $court->rating) }}">
            </div>
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Jam Buka <span style="color:#EF4444;">*</span></label>
                <input class="input" type="time" name="open_time" value="{{ old('open_time', substr($court->open_time ?? '08:00', 0, 5)) }}" required>
            </div>
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Jam Tutup <span style="color:#EF4444;">*</span></label>
                <input class="input" type="time" name="close_time" value="{{ old('close_time', substr($court->close_time ?? '22:00', 0, 5)) }}" required>
            </div>
        </div>

        {{-- Status --}}
        <div class="input-group" style="margin-bottom:28px;">
            <label style="display:flex;align-items:center;cursor:pointer;gap:12px;">
                <input type="checkbox" name="is_active" value="1" style="width:20px;height:20px;accent-color:#22C55E;" {{ $court->is_active ? 'checked' : '' }}>
                <span style="color:white;font-weight:500;">Lapangan Aktif (bisa dipesan)</span>
            </label>
        </div>

        {{-- == GAMBAR == --}}
        <div style="height:1px;background:rgba(255,255,255,0.06);margin-bottom:24px;"></div>
        <h3 style="font-size:14px;font-weight:700;color:#22C55E;margin:0 0 16px;text-transform:uppercase;letter-spacing:0.05em;">Gambar Lapangan</h3>

        {{-- Image preview --}}
        @php
            $currentImg = $court->image_url ?? ($court->image ? asset('storage/'.$court->image) : null);
        @endphp
        @if($currentImg)
        <div style="margin-bottom:16px;">
            <p style="color:#64748B;font-size:12px;margin:0 0 8px;">Gambar saat ini:</p>
            <img src="{{ $currentImg }}" id="img-preview" style="width:200px;height:130px;object-fit:cover;border-radius:12px;border:2px solid rgba(255,255,255,0.1);" onerror="this.src='https://placehold.co/200x130/1E293B/334155?text=Error'">
        </div>
        @else
        <img id="img-preview" src="" style="display:none;width:200px;height:130px;object-fit:cover;border-radius:12px;margin-bottom:16px;border:2px solid rgba(255,255,255,0.1);">
        @endif

        {{-- Toggle source --}}
        <div style="display:flex;gap:8px;margin-bottom:16px;">
            <button type="button" id="tab-upload" onclick="switchTab('upload')"
                style="padding:8px 16px;border-radius:8px;border:1px solid #22C55E;background:#22C55E;color:white;font-size:13px;font-weight:600;cursor:pointer;">
                Upload File
            </button>
            <button type="button" id="tab-url" onclick="switchTab('url')"
                style="padding:8px 16px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:#94A3B8;font-size:13px;font-weight:600;cursor:pointer;">
                URL Gambar
            </button>
        </div>

        <div id="panel-upload">
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">Upload dari komputer (JPG/PNG/WEBP maks 4MB)</label>
                <input class="input" type="file" name="image" accept="image/jpeg,image/png,image/webp" onchange="previewFile(this)">
            </div>
        </div>

        <div id="panel-url" style="display:none;">
            <div class="input-group" style="margin-bottom:0;">
                <label class="input-label">URL Gambar (https://...)</label>
                <input class="input" type="url" name="image_url" id="image-url-input"
                    value="{{ old('image_url', ($court->attributes['image_url'] ?? '')) }}"
                    placeholder="https://contoh.com/gambar.jpg"
                    oninput="previewUrl(this.value)">
                @error('image_url')<p style="color:#F87171;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:12px;margin-top:32px;">
            <button type="submit" class="btn btn-primary" style="padding:12px 28px;font-size:15px;">Simpan Perubahan</button>
            <a href="{{ route('admin.courts.index') }}" class="btn btn-secondary" style="padding:12px 24px;">Batal</a>
        </div>

    </form>
</div>

@push('scripts')
<script>
function switchTab(tab) {
    const isUpload = tab === 'upload';
    document.getElementById('panel-upload').style.display = isUpload ? 'block' : 'none';
    document.getElementById('panel-url').style.display    = isUpload ? 'none' : 'block';

    document.getElementById('tab-upload').style.background    = isUpload ? '#22C55E' : 'transparent';
    document.getElementById('tab-upload').style.color         = isUpload ? 'white'   : '#94A3B8';
    document.getElementById('tab-upload').style.borderColor   = isUpload ? '#22C55E' : 'rgba(255,255,255,0.15)';
    document.getElementById('tab-url').style.background       = !isUpload ? '#22C55E' : 'transparent';
    document.getElementById('tab-url').style.color            = !isUpload ? 'white'   : '#94A3B8';
    document.getElementById('tab-url').style.borderColor      = !isUpload ? '#22C55E' : 'rgba(255,255,255,0.15)';
}

function previewFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { showPreview(e.target.result); };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewUrl(url) {
    if (url) showPreview(url);
}

function showPreview(src) {
    const img = document.getElementById('img-preview');
    img.src = src;
    img.style.display = 'block';
    img.style.marginBottom = '16px';
}

// If there's an existing URL value, show URL tab active
document.addEventListener('DOMContentLoaded', () => {
    const urlVal = document.getElementById('image-url-input')?.value;
    if (urlVal) switchTab('url');
});
</script>
@endpush

@endsection
