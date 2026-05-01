@extends('layouts.admin')
@section('title','Edit Kategori')
@section('page-title','Edit Kategori')
@section('page-subtitle', $category->name)

@section('content')
<div style="max-width:600px;">
<div class="card" style="padding:1.5rem;">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
    @csrf @method('PUT')
    <div style="display:flex; flex-direction:column; gap:1rem;">
        <div>
            <label class="form-label">Nama Kategori <span style="color:#ef4444;">*</span></label>
            <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                   value="{{ old('name', $category->name) }}">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-input" style="resize:none;">{{ old('description', $category->description) }}</textarea>
        </div>
        <div style="display:flex; gap:1rem;">
            <div style="flex:1;">
                <label class="form-label">Warna Label</label>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="color" name="color" value="{{ old('color', $category->color ?? '#c0392b') }}"
                           id="color-pick" style="width:44px; height:38px; border-radius:8px; border:1px solid #e2e8f0; cursor:pointer;">
                    <input type="text" id="color-text" class="form-input" value="{{ old('color', $category->color ?? '#c0392b') }}"
                           maxlength="7" style="font-family:monospace; width:100px;"
                           oninput="document.getElementById('color-pick').value=this.value">
                </div>
            </div>
            <div style="flex:1;">
                <label class="form-label">Urutan</label>
                <input type="number" name="order" class="form-input" value="{{ old('order', $category->order) }}" min="0">
            </div>
        </div>
        <div>
            <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-size:0.875rem; color:#475569;">
                <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} style="accent-color:#c0392b;">
                Kategori aktif
            </label>
        </div>
        <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
    </form>
</div>
</div>
@endsection
@push('scripts')
<script>document.getElementById('color-pick').addEventListener('input', function(){document.getElementById('color-text').value=this.value;});</script>
@endpush
