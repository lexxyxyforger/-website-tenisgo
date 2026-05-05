@extends('layouts.admin')

@section('title', 'Kelola Lapangan')

@section('content')

<div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:20px;border-bottom:1px solid rgba(255,255,255,0.04);">
        <h3 style="font-size:16px;font-weight:700;color:white;margin:0;">Daftar Lapangan</h3>
        <a href="{{ route('admin.courts.create') }}" class="btn btn-primary" style="padding:10px 16px;font-size:14px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Lapangan
        </a>
    </div>

    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Info Lapangan</th>
                    <th>Jenis</th>
                    <th>Harga / Jam</th>
                    <th>Status</th>
                    <th style="width:120px;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courts as $court)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img src="{{ $court->image ? asset('storage/'.$court->image) : 'https://placehold.co/100x100/334155/64748B?text=Court' }}" style="width:48px;height:48px;border-radius:8px;object-fit:cover;">
                            <div>
                                <span style="display:block;color:white;font-weight:600;margin-bottom:2px;">{{ $court->name }}</span>
                                <span style="color:#64748B;font-size:12px;display:flex;align-items:center;gap:4px;">
                                    <svg width="12" height="12" fill="#FCD34D" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    {{ $court->rating }}
                                </span>
                            </div>
                        </div>
                    </td>
                    <td>{{ $court->type }}</td>
                    <td><span style="color:#22C55E;font-weight:600;">{{ $court->formatted_price }}</span></td>
                    <td>
                        @if($court->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:center;gap:8px;">
                            <a href="{{ route('admin.courts.edit', $court) }}" style="color:#3B82F6;background:rgba(59,130,246,0.1);padding:6px;border-radius:6px;" title="Edit">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.courts.destroy', $court) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lapangan ini?');" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" style="color:#EF4444;background:rgba(239,68,68,0.1);padding:6px;border:none;border-radius:6px;cursor:pointer;" title="Hapus">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:32px;color:#64748B;">Belum ada daftar lapangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($courts->hasPages())
    <div style="padding:16px 20px;border-top:1px solid rgba(255,255,255,0.04);">
        {{ $courts->links() }}
    </div>
    @endif
</div>

@endsection
