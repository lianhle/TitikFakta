@extends('layouts.admin')

@section('title', 'Manajemen Artikel')
@section('page-title', 'Artikel')
@section('page-subtitle', 'Kelola semua konten berita')

@section('content')

{{-- Flash --}}
@if(session('success'))
    <div class="flash-msg flash-success">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="flash-msg flash-error">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        {{ session('error') }}
    </div>
@endif

{{-- Filter Bar --}}
<div class="card" style="padding:1rem 1.25rem; margin-bottom:1.25rem;">
    <form method="GET" action="{{ route('admin.articles.index') }}"
          style="display:flex; flex-wrap:wrap; gap:0.75rem; align-items:flex-end;">

        <div style="flex:1; min-width:200px;">
            <label class="form-label">Cari Artikel</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-input" placeholder="Cari judul...">
        </div>

        <div style="min-width:160px;">
            <label class="form-label">Status</label>
            <select name="status" class="form-input">
                <option value="">Semua Status</option>
                @foreach($statuses as $key => $s)
                    <option value="{{ $key }}" {{ request('status')==$key ? 'selected' : '' }}>
                        {{ $s['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="min-width:160px;">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-input">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category')==$cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Filter
            </button>
            @if(request()->hasAny(['search','status','category']))
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>

        <div style="margin-left:auto;">
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Artikel Baru
            </a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card" style="overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40%;">Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Penulis</th>
                <th>Diperbarui</th>
                <th style="text-align:right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
            <tr>
                <td>
                    <div>
                        <a href="{{ route('admin.articles.edit', $article) }}"
                           style="font-weight:500; color:#1e293b; text-decoration:none; line-height:1.4; display:block;"
                           onmouseover="this.style.color='#c0392b'" onmouseout="this.style.color='#1e293b'">
                            {{ Str::limit($article->title, 65) }}
                        </a>
                        @if($article->is_featured || $article->is_breaking)
                            <div style="display:flex; gap:0.3rem; margin-top:0.3rem;">
                                @if($article->is_breaking)
                                    <span style="font-size:0.65rem; font-weight:700; background:#fee2e2; color:#b91c1c; padding:0.1rem 0.4rem; border-radius:4px;">BREAKING</span>
                                @endif
                                @if($article->is_featured)
                                    <span style="font-size:0.65rem; font-weight:700; background:#fef9c3; color:#854d0e; padding:0.1rem 0.4rem; border-radius:4px;">FEATURED</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </td>
                <td>
                    @if($article->category)
                        <span style="font-size:0.8rem; color:#64748b; background:#f1f5f9; padding:0.2rem 0.5rem; border-radius:6px;">
                            {{ $article->category->name }}
                        </span>
                    @else
                        <span style="color:#cbd5e1;">—</span>
                    @endif
                </td>
                <td>
                    <span class="status-badge status-{{ $article->status }}">
                        {{ str_replace('_',' ', $article->status) }}
                    </span>
                </td>
                <td style="font-size:0.82rem; color:#64748b;">{{ $article->author->name ?? '—' }}</td>
                <td style="font-size:0.78rem; color:#94a3b8;">
                    {{ $article->updated_at->diffForHumans() }}
                </td>
                <td style="text-align:right;">
                    <div style="display:flex; gap:0.4rem; justify-content:flex-end;">
                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                              onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:3rem; color:#94a3b8;">
                    <p style="font-size:2rem; margin-bottom:0.5rem;">📄</p>
                    <p>Tidak ada artikel ditemukan.</p>
                    <a href="{{ route('admin.articles.create') }}" style="color:#c0392b; font-size:0.875rem; margin-top:0.5rem; display:inline-block;">+ Buat artikel pertama</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination removed as per instruction to use get() --}}
</div>

@endsection
