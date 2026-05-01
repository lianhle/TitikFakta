@extends('layouts.admin')
@section('title','Pengguna')
@section('page-title','Pengguna')
@section('page-subtitle','Kelola akun redaksi')

@section('content')
@if(session('success'))<div class="flash-msg flash-success">✓ {{ session('success') }}</div>@endif
@if(session('error'))<div class="flash-msg flash-error">✕ {{ session('error') }}</div>@endif

{{-- Filter + Add --}}
<div class="card" style="padding:1rem 1.25rem; margin-bottom:1.25rem;">
    <form method="GET" style="display:flex; flex-wrap:wrap; gap:0.75rem; align-items:flex-end;">
        <div style="flex:1; min-width:180px;">
            <label class="form-label">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Nama atau email...">
        </div>
        <div style="min-width:160px;">
            <label class="form-label">Role</label>
            <select name="role" class="form-input">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->slug }}" {{ request('role')==$role->slug ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request()->hasAny(['search','role']))<a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>@endif
        <div style="margin-left:auto;">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
        </div>
    </form>
</div>

<div class="card" style="overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Pengguna</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Login Terakhir</th>
                <th style="text-align:right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:0.75rem;">
                        <div style="width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,#c0392b,#96281b); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:0.85rem; flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p style="font-weight:600; color:#1e293b; font-size:0.875rem;">{{ $user->name }}</p>
                            @if($user->id === auth()->id())
                                <span style="font-size:0.65rem; background:#dbeafe; color:#1e40af; padding:0.1rem 0.4rem; border-radius:4px; font-weight:600;">Anda</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="font-size:0.82rem; color:#64748b;">{{ $user->email }}</td>
                <td>
                    @php
                        $roleColors = ['super_admin'=>'#fee2e2:#b91c1c','admin'=>'#fef9c3:#854d0e','editor'=>'#dbeafe:#1e40af','journalist'=>'#dcfce7:#166534','contributor'=>'#f3e8ff:#6b21a8'];
                        [$bg,$fg] = explode(':', $roleColors[$user->role->slug ?? ''] ?? '#f1f5f9:#64748b');
                    @endphp
                    <span style="font-size:0.75rem; background:{{ $bg }}; color:{{ $fg }}; padding:0.2rem 0.6rem; border-radius:9999px; font-weight:600;">
                        {{ $user->role->name ?? '—' }}
                    </span>
                </td>
                <td>
                    @if($user->is_active)
                        <span style="font-size:0.75rem; background:#dcfce7; color:#166534; padding:0.2rem 0.5rem; border-radius:9999px; font-weight:600;">Aktif</span>
                    @else
                        <span style="font-size:0.75rem; background:#fee2e2; color:#b91c1c; padding:0.2rem 0.5rem; border-radius:9999px; font-weight:600;">Nonaktif</span>
                    @endif
                </td>
                <td style="font-size:0.78rem; color:#94a3b8;">
                    {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : '—' }}
                </td>
                <td style="text-align:right;">
                    <div style="display:flex; gap:0.4rem; justify-content:flex-end;">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary btn-sm">Edit</a>
                        @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" style="display:contents;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-secondary' }}">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Hapus pengguna ini?')" style="display:contents;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center; padding:3rem; color:#94a3b8;">Belum ada pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
        <div style="padding:1rem 1.25rem; border-top:1px solid #f1f5f9;">{{ $users->links() }}</div>
    @endif
</div>
@endsection
