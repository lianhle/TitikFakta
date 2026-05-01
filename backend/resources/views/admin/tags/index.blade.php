@extends('layouts.admin')
@section('title','Manajemen Tag')
@section('page-title','Tag')
@section('page-subtitle','Kelola tag artikel')

@section('content')
@if(session('success'))<div class="flash-msg flash-success">✓ {{ session('success') }}</div>@endif
@if(session('error'))<div class="flash-msg flash-error">✕ {{ session('error') }}</div>@endif

<div style="display:grid; grid-template-columns:300px 1fr; gap:1.5rem; align-items:start;">

    {{-- Add Tag Form --}}
    <div class="card" style="padding:1.25rem;">
        <h3 style="font-weight:600; font-size:0.9rem; color:#1e293b; margin-bottom:1rem;">Tambah Tag Baru</h3>
        <form method="POST" action="{{ route('admin.tags.store') }}">
            @csrf
            <div style="margin-bottom:0.75rem;">
                <label class="form-label">Nama Tag</label>
                <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       placeholder="cth: Korupsi" value="{{ old('name') }}" autofocus>
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Tambah Tag</button>
        </form>
    </div>

    {{-- Tag List --}}
    <div class="card" style="overflow:hidden;">
        <div style="padding:1rem 1.25rem; border-bottom:1px solid #f1f5f9;">
            <h3 style="font-weight:600; font-size:0.9rem; color:#1e293b;">Semua Tag ({{ $tags->total() }})</h3>
        </div>
        <div style="padding:1.25rem;">
            <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                @forelse($tags as $tag)
                <div style="display:inline-flex; align-items:center; gap:0.5rem; background:#f8fafc; border:1px solid #e2e8f0; border-radius:9999px; padding:0.3rem 0.75rem;">
                    <span style="font-size:0.82rem; color:#475569; font-weight:500;">{{ $tag->name }}</span>
                    <span style="font-size:0.72rem; color:#94a3b8; background:#e2e8f0; padding:0.1rem 0.4rem; border-radius:9999px;">{{ $tag->articles_count }}</span>
                    <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}"
                          onsubmit="return confirm('Hapus tag {{ $tag->name }}?')" style="display:contents;">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:none; border:none; cursor:pointer; color:#94a3b8; padding:0; line-height:1; font-size:0.9rem;"
                                onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'">×</button>
                    </form>
                </div>
                @empty
                <p style="color:#94a3b8; font-size:0.85rem;">Belum ada tag.</p>
                @endforelse
            </div>
        </div>
        @if($tags->hasPages())
            <div style="padding:1rem 1.25rem; border-top:1px solid #f1f5f9;">{{ $tags->links() }}</div>
        @endif
    </div>
</div>
@endsection
