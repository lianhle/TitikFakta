@extends('layouts.admin')
@section('title','Tambah Pengguna')
@section('page-title','Tambah Pengguna')

@section('content')
<div class="w-full">
<div class="card w-full" style="padding:2rem;">
    <form method="POST" action="{{ route('admin.users.store') }}">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
            <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                   value="{{ old('name') }}" placeholder="Ahmad Fauzi">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Email <span style="color:#ef4444;">*</span></label>
            <input type="email" name="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                   value="{{ old('email') }}" placeholder="nama@titikfakta.id">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Password <span style="color:#ef4444;">*</span></label>
            <input type="password" name="password" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                   placeholder="Min. 8 karakter, huruf besar, angka">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Role <span style="color:#ef4444;">*</span></label>
            <select name="role_id" class="form-input {{ $errors->has('role_id') ? 'is-invalid' : '' }}">
                <option value="">— Pilih Role —</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id')==$role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
            @error('role_id')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label class="form-label">Bio</label>
            <textarea name="bio" rows="4" class="form-input" style="resize:none;"
                      placeholder="Profil singkat redaktur...">{{ old('bio') }}</textarea>
        </div>
    </div>
    
    <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:2rem; border-top:1px solid #e2e8f0; padding-top:1.5rem;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Tambah Pengguna</button>
    </div>
    </form>
</div>
</div>
@endsection
