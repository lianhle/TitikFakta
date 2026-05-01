@extends('layouts.admin')
@section('title','Tambah Kategori')
@section('page-title','Tambah Kategori')

@section('content')
<div style="max-width:600px;">
<div class="card" style="padding:1.5rem;">
    <form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf
    <div style="display:flex; flex-direction:column; gap:1rem;">
        <div>
            <label class="form-label">Nama Kategori <span style="color:#ef4444;">*</span></label>
            <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                   value="{{ old('name') }}" placeholder="cth: Politik">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-input" style="resize:none;"
                      placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
        </div>
        <div style="display:flex; gap:1rem;">
            <div style="flex:1;">
                <label class="form-label">Warna Label</label>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="color" name="color" value="{{ old('color','#c0392b') }}"
                           id="color-pick" style="width:44px; height:38px; border-radius:8px; border:1px solid #e2e8f0; cursor:pointer;">
                    <input type="text" id="color-text" class="form-input" value="{{ old('color','#c0392b') }}"
                           maxlength="7" style="font-family:monospace; width:100px;"
                           oninput="document.getElementById('color-pick').value=this.value">
                </div>
            </div>
            <div style="flex:1;">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="order" class="form-input" value="{{ old('order',0) }}" min="0">
            </div>
        </div>
        <div>
            <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-size:0.875rem; color:#475569;">
                <input type="checkbox" name="is_active" value="1" checked style="accent-color:#c0392b;">
                Kategori aktif (tampil di portal)
            </label>
        </div>
        <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
    </form>
</div>
</div>
@endsection
@push('scripts')
<script>
document.getElementById('color-pick').addEventListener('input', function() {
    document.getElementById('color-text').value = this.value;
});
</script>
@endpush
