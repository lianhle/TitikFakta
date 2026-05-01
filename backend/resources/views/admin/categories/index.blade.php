@extends('layouts.admin')
@section('title','Kategori')
@section('page-title','Kategori')
@section('page-subtitle','Kelola kategori berita')

@section('content')
@if(session('success'))<div class="flash-msg flash-success">✓ {{ session('success') }}</div>@endif
@if(session('error'))<div class="flash-msg flash-error">✕ {{ session('error') }}</div>@endif

<div style="display:flex; justify-content:flex-end; margin-bottom:1.25rem;">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Tambah Kategori
    </a>
</div>

<div class="card" style="overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Warna</th>
                <th>Nama</th>
                <th>Slug</th>
                <th>Artikel</th>
                <th>Status</th>
                <th>Urutan</th>
                <th style="text-align:right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
            <tr>
                <td>
                    <div style="width:28px; height:28px; border-radius:50%; background:{{ $cat->color ?? '#94a3b8' }}; box-shadow:0 2px 6px rgba(0,0,0,0.15);"></div>
                </td>
                <td style="font-weight:600; color:#1e293b;">{{ $cat->name }}</td>
                <td style="font-size:0.8rem; color:#94a3b8; font-family:monospace;">{{ $cat->slug }}</td>
                <td style="font-weight:600;">{{ $cat->articles_count }}</td>
                <td>
                    @if($cat->is_active)
                        <span style="font-size:0.75rem; background:#dcfce7; color:#166534; padding:0.2rem 0.5rem; border-radius:9999px; font-weight:600;">Aktif</span>
                    @else
                        <span style="font-size:0.75rem; background:#f1f5f9; color:#64748b; padding:0.2rem 0.5rem; border-radius:9999px; font-weight:600;">Nonaktif</span>
                    @endif
                </td>
                <td style="color:#64748b;">{{ $cat->order }}</td>
                <td style="text-align:right;">
                    <div style="display:flex; gap:0.4rem; justify-content:flex-end;">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center; padding:3rem; color:#94a3b8;">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
        <div style="padding:1rem 1.25rem; border-top:1px solid #f1f5f9;">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
