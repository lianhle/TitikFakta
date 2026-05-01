@extends('layouts.admin')
@section('title','Pengaturan Situs')
@section('page-title','Pengaturan Situs')
@section('page-subtitle','Konfigurasi umum portal TitikFakta')

@section('content')
@if(session('success'))<div class="flash-msg flash-success">✓ {{ session('success') }}</div>@endif

<form method="POST" action="{{ route('admin.settings.update') }}">
@csrf

<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

    {{-- General --}}
    <div class="card" style="padding:1.5rem;">
        <h3 style="font-weight:700; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:1.25rem; padding-bottom:0.75rem; border-bottom:1px solid #f1f5f9;">Informasi Umum</h3>
        <div style="display:flex; flex-direction:column; gap:1rem;">
            <div>
                <label class="form-label">Nama Situs</label>
                <input type="text" name="site_name" class="form-input"
                       value="{{ old('site_name', $settings['site_name']->value ?? '') }}">
            </div>
            <div>
                <label class="form-label">Tagline</label>
                <input type="text" name="site_tagline" class="form-input"
                       value="{{ old('site_tagline', $settings['site_tagline']->value ?? '') }}">
            </div>
            <div>
                <label class="form-label">Email Redaksi</label>
                <input type="email" name="site_email" class="form-input"
                       value="{{ old('site_email', $settings['site_email']->value ?? '') }}">
            </div>
            <div>
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="site_phone" class="form-input"
                       value="{{ old('site_phone', $settings['site_phone']->value ?? '') }}">
            </div>
            <div>
                <label class="form-label">Alamat</label>
                <input type="text" name="site_address" class="form-input"
                       value="{{ old('site_address', $settings['site_address']->value ?? '') }}">
            </div>
        </div>
    </div>

    {{-- SEO & Content --}}
    <div style="display:flex; flex-direction:column; gap:1.5rem;">
        <div class="card" style="padding:1.5rem;">
            <h3 style="font-weight:700; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:1.25rem; padding-bottom:0.75rem; border-bottom:1px solid #f1f5f9;">SEO</h3>
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <div>
                    <label class="form-label">Meta Description</label>
                    <textarea name="seo_description" rows="3" class="form-input" style="resize:none;">{{ old('seo_description', $settings['seo_description']->value ?? '') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Meta Keywords</label>
                    <input type="text" name="seo_keywords" class="form-input"
                           value="{{ old('seo_keywords', $settings['seo_keywords']->value ?? '') }}"
                           placeholder="kata1, kata2, kata3">
                    <p class="form-hint">Pisahkan dengan koma</p>
                </div>
            </div>
        </div>

        <div class="card" style="padding:1.5rem;">
            <h3 style="font-weight:700; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:1.25rem; padding-bottom:0.75rem; border-bottom:1px solid #f1f5f9;">Konten</h3>
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <div>
                    <label class="form-label">Artikel per Halaman</label>
                    <input type="number" name="articles_per_page" class="form-input" min="5" max="50"
                           value="{{ old('articles_per_page', $settings['articles_per_page']->value ?? 15) }}">
                </div>
                <div>
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-size:0.875rem; color:#475569;">
                        <input type="hidden" name="breaking_active" value="0">
                        <input type="checkbox" name="breaking_active" value="1"
                               {{ old('breaking_active', $settings['breaking_active']->value ?? '1') == '1' ? 'checked' : '' }}
                               style="accent-color:#c0392b; width:16px; height:16px;">
                        Tampilkan ticker Breaking News
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="margin-top:1.5rem; display:flex; justify-content:flex-end;">
    <button type="submit" class="btn btn-primary" style="padding:0.75rem 2rem;">
        💾 Simpan Pengaturan
    </button>
</div>
</form>
@endsection
