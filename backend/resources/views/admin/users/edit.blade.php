@extends('layouts.admin')
@section('title','Edit Pengguna')
@section('page-title','Edit Pengguna')
@section('page-subtitle', $user->name)

@section('content')
<div class="w-full">
<div class="card w-full" style="padding:2rem;">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Password Baru <span style="color:#94a3b8;">(kosongkan jika tidak diubah)</span></label>
            <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter, huruf besar, angka">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="form-label">Role</label>
            <select name="role_id" class="form-input">
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id',$user->role_id)==$role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="form-label">Bio</label>
            <textarea name="bio" rows="4" class="form-input" style="resize:none;">{{ old('bio', $user->bio) }}</textarea>
        </div>
    </div>
    
    <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:2rem; border-top:1px solid #e2e8f0; padding-top:1.5rem;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui Pengguna</button>
    </div>
    </form>
</div>
</div>
@endsection
