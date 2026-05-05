@extends('layouts.admin')

@section('title', 'Manajemen Users')

@section('content')

<div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:20px;border-bottom:1px solid rgba(255,255,255,0.04);">
        <h3 style="font-size:16px;font-weight:700;color:white;margin:0;">Daftar Pengguna</h3>
    </div>

    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email / Telepon</th>
                    <th>Bergabung</th>
                    <th>Role</th>
                    <th style="width:140px;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img src="{{ $u->avatar ? asset('storage/'.$u->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($u->name).'&background=334155&color=fff' }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                            <span style="display:block;color:white;font-weight:600;">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td>
                        <span style="display:block;color:#CBD5E1;">{{ $u->email }}</span>
                        <span style="color:#64748B;font-size:12px;">{{ $u->phone ?? '-' }}</span>
                    </td>
                    <td>{{ $u->created_at->translatedFormat('d M Y') }}</td>
                    <td>
                        @if($u->isAdmin())
                            <span class="badge badge-warning" style="background:rgba(234,179,8,0.15);color:#FCD34D;">Admin</span>
                        @else
                            <span class="badge badge-success" style="background:rgba(59,130,246,0.15);color:#93C5FD;border-color:rgba(59,130,246,0.25);">User</span>
                        @endif
                    </td>
                    <td>
                        @if(auth()->id() !== $u->id)
                            <div style="display:flex;align-items:center;justify-content:center;gap:8px;">
                                <form method="POST" action="{{ route('admin.users.toggle-role', $u) }}" title="Ubah Role" style="margin:0;">
                                    @csrf @method('PATCH')
                                    <button type="submit" style="color:#EAB308;background:rgba(234,179,8,0.1);padding:6px;border:none;border-radius:6px;cursor:pointer;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Yakin ingin menghapus user ini secara permanen?');" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="color:#EF4444;background:rgba(239,68,68,0.1);padding:6px;border:none;border-radius:6px;cursor:pointer;" title="Hapus">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                    </button>
                                </form>
                            </div>
                        @else
                            <span style="color:#64748B;font-size:12px;font-style:italic;">(Akun Anda)</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:32px;color:#64748B;">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="padding:16px 20px;border-top:1px solid rgba(255,255,255,0.04);">
        {{ $users->links() }}
    </div>
    @endif
</div>

@endsection
