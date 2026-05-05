@extends('layouts.admin')

@section('title', 'Tambah Lapangan')

@section('content')

<div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:24px;max-width:800px;">
    
    <form method="POST" action="{{ route('admin.courts.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="input-group">
                <label class="input-label">Nama Lapangan</label>
                <input class="input" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Padel Court 1" required>
            </div>
            <div class="input-group">
                <label class="input-label">Jenis</label>
                <select name="type" class="input" style="appearance:auto;">
                    <option value="Indoor" {{ old('type') == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                    <option value="Outdoor" {{ old('type') == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                    <option value="Semi Indoor" {{ old('type') == 'Semi Indoor' ? 'selected' : '' }}>Semi Indoor</option>
                </select>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="input-group">
                <label class="input-label">Harga per Jam (Rp)</label>
                <input class="input" type="number" name="price_per_hour" value="{{ old('price_per_hour') }}" placeholder="Contoh: 150000" min="0" required>
            </div>
            <div class="input-group">
                <label class="input-label">Rating Awal (1 - 5)</label>
                <input class="input" type="number" name="rating" step="0.1" value="{{ old('rating', 4.5) }}" min="1" max="5">
            </div>
        </div>

        <div class="input-group">
            <label class="input-label">Lokasi</label>
            <input class="input" type="text" name="location" value="{{ old('location') }}" placeholder="Contoh: Area A">
        </div>

        <div class="input-group">
            <label class="input-label">Deskripsi</label>
            <textarea class="input" name="description" rows="3" placeholder="Informasi tambahan fasilitas...">{{ old('description') }}</textarea>
        </div>

        <div class="input-group">
            <label class="input-label">Foto Lapangan (Opsional)</label>
            <input class="input" type="file" name="image" accept="image/*">
            <p style="color:#64748B;font-size:12px;margin-top:6px;">Format JPG, PNG, WEBP. Maks 2MB.</p>
        </div>

        <div class="input-group" style="margin-bottom:32px;">
            <label style="display:flex;align-items:center;cursor:pointer;gap:12px;">
                <input type="checkbox" name="is_active" value="1" style="width:20px;height:20px;accent-color:#22C55E;" checked>
                <span style="color:white;font-weight:500;">Aktifkan lapangan ini</span>
            </label>
        </div>

        <div style="display:flex;gap:12px;">
            <button type="submit" class="btn btn-primary" style="padding:12px 24px;">Simpan Lapangan</button>
            <a href="{{ route('admin.courts.index') }}" class="btn btn-secondary" style="padding:12px 24px;">Batal</a>
        </div>
    </form>

</div>

@endsection
