@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel')
@section('page-subtitle', Str::limit($article->title, 60))

@push('styles')
<style>
    .tag-chip { display:inline-flex; align-items:center; gap:0.3rem; background:#f1f5f9; color:#475569; border-radius:9999px; padding:0.25rem 0.6rem; font-size:0.78rem; font-weight:500; cursor:pointer; transition:background 0.15s; }
    .tag-chip:hover { background:#fee2e2; color:#b91c1c; }
    .tag-chip.selected { background:#c0392b; color:#fff; }
    .sidebar-panel { background:#f8fafc; border-radius:10px; border:1px solid #e2e8f0; padding:1rem; margin-bottom:1rem; }
    .sidebar-panel h4 { font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:0.75rem; }
    .char-count { font-size:0.7rem; color:#94a3b8; text-align:right; margin-top:0.2rem; }
    .transition-step { display:inline-flex; align-items:center; gap:0.3rem; padding:0.3rem 0.7rem; border-radius:8px; font-size:0.78rem; font-weight:500; border:1px solid; cursor:pointer; transition:all 0.15s; background:#fff; }
</style>
@endpush

@section('content')

<form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" id="article-form">
@csrf @method('PUT')

<div style="display:grid; grid-template-columns:1fr 300px; gap:1.5rem; align-items:start;">

    {{-- Left --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        @if(session('success'))
            <div class="flash-msg flash-success" style="margin-bottom:0;">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flash-msg flash-error" style="margin-bottom:0;">{{ session('error') }}</div>
        @endif

        {{-- Workflow Status Bar --}}
        <div class="card" style="padding:1rem 1.25rem; display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
            <div>
                <span style="font-size:0.75rem; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Status Saat Ini</span>
                <div style="margin-top:0.25rem;">
                    <span class="status-badge status-{{ $article->status }}" style="font-size:0.8rem;">
                        {{ str_replace('_',' ', $article->status) }}
                    </span>
                </div>
            </div>

            @if(!empty($transitions))
            <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap; margin-left:auto;">
                <span style="font-size:0.78rem; color:#94a3b8;">Ubah ke →</span>
                @foreach($transitions as $newStatus)
                <button type="button"
                        class="transition-step status-{{ $newStatus }}"
                        onclick="changeStatus('{{ $newStatus }}', '{{ $statuses[$newStatus]['label'] }}')"
                        style="border-color: currentColor;">
                    {{ $statuses[$newStatus]['label'] ?? $newStatus }}
                </button>
                @endforeach
            </div>
            @endif
        </div>

        <div class="card" style="padding:1.25rem;">
            <label class="form-label" for="title">Judul Artikel <span style="color:#ef4444;">*</span></label>
            <textarea name="title" id="title" rows="2"
                      class="form-input {{ $errors->has('title') ? 'is-invalid' : '' }}"
                      style="resize:none; font-size:1.1rem; font-weight:600; line-height:1.4;">{{ old('title', $article->title) }}</textarea>
            @error('title') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="card" style="padding:1.25rem;">
            <label class="form-label" for="excerpt">Ringkasan</label>
            <textarea name="excerpt" id="excerpt" rows="3"
                      class="form-input" style="resize:vertical;">{{ old('excerpt', $article->excerpt) }}</textarea>
        </div>

        <div class="card" style="padding:1.25rem;">
            <label class="form-label">Isi Artikel <span style="color:#ef4444;">*</span></label>
            <textarea name="body" id="article-body"
                      class="form-input {{ $errors->has('body') ? 'is-invalid' : '' }}"
                      style="min-height:400px; resize:vertical; font-family: 'Source Serif 4', serif; font-size:1rem; line-height:1.7;">{{ old('body', $article->body) }}</textarea>
            @error('body') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        {{-- Cover Image --}}
        <div class="card" style="padding:1.25rem;">
            <label class="form-label">Gambar Cover</label>

            {{-- Hidden Inputs --}}
            <input type="file" id="cover_image" name="cover_image" accept="image/*" style="display:none;" onchange="previewImage(event)">
            <input type="hidden" name="cover_image_url" id="cover_image_url" value="{{ old('cover_image_url', '') }}">
            <input type="hidden" name="remove_cover_image" id="remove_cover_image" value="{{ old('remove_cover_image', '0') }}">

            @php
                $coverShowPreview = false;
                $coverPreviewUrl  = '';
                if (old('remove_cover_image') === '1') {
                    // User explicitly removed during failed validation
                    $coverShowPreview = false;
                } elseif (old('cover_image_url')) {
                    $coverPreviewUrl  = old('cover_image_url');
                    $coverShowPreview = true;
                } elseif ($article->cover_image) {
                    $coverShowPreview = true;
                    $coverPreviewUrl  = \Illuminate\Support\Str::startsWith($article->cover_image, ['http://', 'https://'])
                        ? $article->cover_image
                        : '/storage/' . ltrim($article->cover_image, '/');
                }
            @endphp

            {{-- Dropzone (shown when no image) --}}
            <div id="drop-zone"
                 style="border:2px dashed #e2e8f0; border-radius:10px; padding:2rem; text-align:center; cursor:pointer; transition:border-color 0.2s, background 0.2s; {{ $coverShowPreview ? 'display:none;' : 'display:block;' }}"
                 ondragenter="event.preventDefault(); this.style.borderColor='#c0392b'; this.style.background='#fff5f5';"
                 ondragover="event.preventDefault(); this.style.borderColor='#c0392b'; this.style.background='#fff5f5';"
                 ondragleave="this.style.borderColor='#e2e8f0'; this.style.background='';"
                 ondrop="handleDrop(event)"
                 onclick="document.getElementById('cover_image').click()">
                <svg style="width:2.5rem; height:2.5rem; color:#cbd5e1; margin:0 auto 0.75rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p style="font-size:0.85rem; color:#64748b; margin-bottom:0.25rem;">Klik, seret gambar ke sini, atau drop gambar dari browser</p>
                <p style="font-size:0.75rem; color:#94a3b8;">JPG, PNG, WebP — Maks. 5MB</p>
            </div>

            {{-- Preview (shown when image exists) --}}
            <div id="image-preview" style="{{ $coverShowPreview ? 'display:block;' : 'display:none;' }} margin-top:0.5rem; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;">
                <img id="preview-img"
                     src="{{ $coverPreviewUrl }}"
                     style="width:100%; display:block; object-fit:cover; max-height:300px; min-height:180px; background:#f1f5f9;"
                     onerror="this.onerror=null;this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22800%22%20height%3D%22400%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20fill%3D%22%23e2e8f0%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20fill%3D%22%2364748b%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%20text-anchor%3D%22middle%22%20dy%3D%22.3em%22%3EGambar%20Tidak%20Ditemukan%3C%2Ftext%3E%3C%2Fsvg%3E';">
                {{-- Always-visible action buttons --}}
                <div style="display:flex; gap:0.5rem; padding:0.6rem 0.75rem; background:rgba(15,23,42,0.75); align-items:center;">
                    <button type="button"
                            onclick="document.getElementById('cover_image').click()"
                            style="flex:1; background:#3b82f6; border:none; color:#fff; padding:0.4rem 0.75rem; border-radius:6px; font-size:0.8rem; font-weight:600; cursor:pointer;">
                        🔄 Ganti Gambar
                    </button>
                    <button type="button"
                            onclick="clearImage()"
                            style="flex:1; background:#ef4444; border:none; color:#fff; padding:0.4rem 0.75rem; border-radius:6px; font-size:0.8rem; font-weight:600; cursor:pointer;">
                        🗑 Hapus Gambar
                    </button>
                </div>
            </div>

            <div style="margin-top:0.75rem;">
                <label class="form-label">Caption Gambar</label>
                <input type="text" name="cover_caption" class="form-input" value="{{ old('cover_caption', $article->cover_caption) }}" placeholder="Sumber / keterangan gambar...">
            </div>
        </div>

        {{-- Video --}}
        <div class="card" style="padding:1.25rem;">
            <label class="form-label">Video Berita (Opsional)</label>
            <div style="margin-bottom:1rem; display:flex; gap:1.5rem;">
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="radio" name="video_type" value="none" {{ old('video_type', $article->video_type ?? 'none') == 'none' ? 'checked' : '' }} onchange="toggleVideoType(this.value)" style="accent-color:#c0392b;"> Tidak Ada
                </label>
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="radio" name="video_type" value="upload" {{ old('video_type', $article->video_type) == 'upload' ? 'checked' : '' }} onchange="toggleVideoType(this.value)" style="accent-color:#c0392b;"> Upload Video
                </label>
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="radio" name="video_type" value="youtube" {{ old('video_type', $article->video_type) == 'youtube' ? 'checked' : '' }} onchange="toggleVideoType(this.value)" style="accent-color:#c0392b;"> YouTube
                </label>
            </div>

            <div id="video-upload-section" style="display:{{ old('video_type', $article->video_type) == 'upload' ? 'block' : 'none' }}; margin-bottom:1rem;">
                @if($article->video_type == 'upload' && $article->video_url)
                    <div style="margin-bottom:0.75rem; background:#f8fafc; padding:0.75rem; border-radius:8px;">
                        <p style="font-size:0.8rem; color:#64748b; margin-bottom:0.5rem;">Video saat ini:</p>
                        <video controls style="max-width:100%; border-radius:6px; max-height:200px;">
                            <source src="{{ Storage::disk('public')->url($article->video_url) }}">
                            Browser Anda tidak mendukung tag video.
                        </video>
                    </div>
                @endif
                <label class="form-label">File Video {{ $article->video_type == 'upload' ? 'Baru ' : '' }}(Maks 100MB)</label>
                <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime" class="form-input" style="padding:0.5rem; background:#fff;">
                <p class="form-hint" style="margin-top:0.25rem;">Biarkan kosong jika tidak ingin mengubah video.</p>
                @error('video_file') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div id="video-youtube-section" style="display:{{ old('video_type', $article->video_type) == 'youtube' ? 'block' : 'none' }}; margin-bottom:1rem;">
                @if($article->video_type == 'youtube' && $article->video_url)
                    <div style="margin-bottom:0.75rem; background:#f8fafc; padding:0.75rem; border-radius:8px;">
                        <p style="font-size:0.8rem; color:#64748b; margin-bottom:0.5rem;">Video saat ini:</p>
                        <iframe src="{{ $article->video_url }}" width="100%" height="200" style="border-radius:6px; border:none;" allowfullscreen></iframe>
                    </div>
                @endif
                <label class="form-label">URL YouTube</label>
                <input type="url" name="video_url" class="form-input {{ $errors->has('video_url') ? 'is-invalid' : '' }}" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('video_url', $article->video_type == 'youtube' ? $article->video_url : '') }}">
                <p class="form-hint" style="margin-top:0.25rem;">Contoh: https://www.youtube.com/watch?v=xxxx atau https://youtu.be/xxxx</p>
                @error('video_url') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div id="video-caption-section" style="display:{{ old('video_type', $article->video_type) && old('video_type', $article->video_type) != 'none' ? 'block' : 'none' }};">
                <label class="form-label">Caption Video</label>
                <input type="text" name="video_caption" class="form-input" placeholder="Sumber atau keterangan video..." value="{{ old('video_caption', $article->video_caption) }}">
            </div>
        </div>

    </div>

    {{-- Right --}}
    <div style="position: sticky; top: 84px; align-self: start; max-height: calc(100vh - 108px); overflow-y: auto; padding-right: 0.5rem;" class="scrollbar-hide">
        <div class="card" style="padding:1.25rem; margin-bottom:1rem;">
            <h4 style="font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:0.75rem;">Publikasi</h4>

            <div style="margin-bottom:0.875rem;">
                <label class="form-label">Status</label>
                <select name="status" class="form-input" onchange="handleStatusChange(this.value)">
                    @foreach($statuses as $key => $s)
                        <option value="{{ $key }}" {{ old('status',$article->status)==$key ? 'selected' : '' }}>
                            {{ $s['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="scheduled-field" style="display:{{ $article->status=='scheduled' ? 'block' : 'none' }}; margin-bottom:0.875rem;">
                <label class="form-label">Jadwal Terbit</label>
                <input type="datetime-local" name="scheduled_at" class="form-input"
                       value="{{ old('scheduled_at', $article->scheduled_at?->format('Y-m-d\TH:i')) }}">
            </div>

            <div style="margin-bottom:0.875rem;">
                <label class="form-label" for="category_id">Kategori <span style="color:#ef4444;">*</span></label>
                <select name="category_id" id="category_id" class="form-input">
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id',$article->category_id)==$cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; flex-direction:column; gap:0.5rem; padding:0.75rem; background:#f8fafc; border-radius:8px; margin-bottom:0.875rem;">
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-size:0.85rem; color:#475569;">
                    <input type="checkbox" name="is_featured" value="1" {{ $article->is_featured ? 'checked' : '' }} style="accent-color:#c0392b;">
                    ⭐ Artikel Pilihan
                </label>
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-size:0.85rem; color:#475569;">
                    <input type="checkbox" name="is_breaking" value="1" {{ $article->is_breaking ? 'checked' : '' }} style="accent-color:#c0392b;">
                    🔴 Breaking News
                </label>
            </div>

            @if($article->published_at)
                <p style="font-size:0.75rem; color:#94a3b8; margin-bottom:0.875rem;">
                    📅 Tayang: {{ $article->published_at->isoFormat('D MMMM Y, HH:mm') }}
                </p>
            @endif

            <div style="display:flex; flex-direction:column; gap:0.5rem;">
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    Perbarui Artikel
                </button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary" style="width:100%; justify-content:center;">Batal</a>
                
                {{-- Tombol Hapus dikaitkan ke form di luar form utama --}}
                <button type="submit" form="delete-article-form" class="btn btn-danger" style="width:100%; justify-content:center;">
                    Hapus Artikel
                </button>
            </div>
        </div>

        {{-- Tags --}}
        <div class="sidebar-panel">
            <h4>Tag</h4>
            <div id="tag-container" style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:0.75rem;">
                @php $articleTagNames = $article->tags->pluck('name')->toArray(); @endphp
                @foreach($tags as $tag)
                    <span class="tag-chip {{ in_array($tag->name, $articleTagNames) ? 'selected' : '' }}"
                          data-id="{{ $tag->id }}" data-name="{{ $tag->name }}"
                          onclick="toggleTag(this)">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
            <div id="selected-tags-inputs">
                @foreach($article->tags as $tag)
                    <input type="hidden" name="tags[]" value="{{ $tag->name }}">
                @endforeach
            </div>
            <input type="text" id="new-tag-input" class="form-input"
                   placeholder="Tambah tag baru..." style="font-size:0.8rem;"
                   onkeypress="if(event.key==='Enter'){event.preventDefault();addNewTag();}">
        </div>

        {{-- SEO --}}
        <div class="sidebar-panel">
            <h4>SEO</h4>
            <div style="margin-bottom:0.75rem;">
                <label class="form-label">Meta Title</label>
                <input type="text" name="seo_title" class="form-input" maxlength="70"
                       value="{{ old('seo_title', $article->seo_title) }}" placeholder="Judul mesin pencari...">
            </div>
            <div>
                <label class="form-label">Meta Description</label>
                <textarea name="seo_desc" rows="3" class="form-input" maxlength="160"
                          style="resize:none;" placeholder="Deskripsi untuk Google...">{{ old('seo_desc', $article->seo_desc) }}</textarea>
            </div>
        </div>
    </div>

</div>
</form>

{{-- Form Hapus (Terpisah untuk menghindari nested form bug) --}}
<form id="delete-article-form" method="POST" action="{{ route('admin.articles.destroy', $article) }}"
      onsubmit="return confirm('Hapus artikel ini secara permanen?')" style="display:none;">
    @csrf @method('DELETE')
</form>

{{-- Status Change Modal --}}
<div id="status-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:12px; padding:1.5rem; width:100%; max-width:420px; margin:1rem;">
        <h3 style="font-size:1rem; font-weight:600; color:#1e293b; margin-bottom:0.5rem;">Ubah Status Artikel</h3>
        <p style="font-size:0.85rem; color:#64748b; margin-bottom:1rem;">
            Ubah status ke: <strong id="modal-status-label"></strong>
        </p>
        <form method="POST" action="{{ route('admin.articles.status', $article) }}">
            @csrf
            <input type="hidden" name="status" id="modal-status-value">
            <div style="margin-bottom:1rem;">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="note" rows="3" class="form-input" placeholder="Tambahkan catatan untuk penulis..." style="resize:none;"></textarea>
            </div>
            <div style="display:flex; gap:0.5rem; justify-content:flex-end;">
                <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Konfirmasi</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#article-body',
    plugins: 'autolink lists link image charmap anchor searchreplace fullscreen media table code wordcount',
    toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | fullscreen code',
    height: 450, skin: 'oxide', content_css: 'default', menubar: false, statusbar: true, branding: false,
    content_style: "body { font-family: 'Source Serif 4', Georgia, serif; font-size: 16px; line-height: 1.7; color: #1e293b; padding: 1rem; }",
    images_upload_url: '{{ route("admin.media.store") }}',
    images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
        const fd = new FormData();
        fd.append('file', blobInfo.blob(), blobInfo.filename());
        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        fetch('{{ route("admin.media.store") }}', { method:'POST', body:fd })
            .then(r=>r.json())
            .then(d=>{ if(d.success) resolve(d.url); else reject('Gagal'); })
            .catch(()=>reject('Gagal'));
    })
});

function handleStatusChange(val) {
    document.getElementById('scheduled-field').style.display = val === 'scheduled' ? 'block' : 'none';
}

function changeStatus(status, label) {
    document.getElementById('modal-status-value').value = status;
    document.getElementById('modal-status-label').textContent = label;
    document.getElementById('status-modal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('status-modal').style.display = 'none';
}

function previewImage(e) {
    const file = e.target.files[0]; 
    if (!file) return;
    if (!file.type.startsWith('image/')) { alert('File harus berupa gambar!'); document.getElementById('cover_image').value=''; return; }
    if (file.size > 5 * 1024 * 1024) { alert('Ukuran file maksimal 5MB!'); document.getElementById('cover_image').value=''; return; }
    // Reset deletion flag & URL input
    document.getElementById('remove_cover_image').value = '0';
    document.getElementById('cover_image_url').value = '';
    // Show preview
    const previewUrl = URL.createObjectURL(file);
    document.getElementById('preview-img').src = previewUrl;
    document.getElementById('image-preview').style.display = 'block';
    document.getElementById('drop-zone').style.display = 'none';
}

function clearImage() {
    // Clear all inputs
    document.getElementById('cover_image').value = '';
    document.getElementById('cover_image_url').value = '';
    // Mark for deletion in backend
    document.getElementById('remove_cover_image').value = '1';
    console.log('[Cover] remove_cover_image set to:', document.getElementById('remove_cover_image').value);
    // Show dropzone, hide preview
    document.getElementById('drop-zone').style.display = 'block';
    document.getElementById('image-preview').style.display = 'none';
}


function handleDrop(e) {
    e.preventDefault();
    document.getElementById('drop-zone').style.borderColor = '#e2e8f0';
    
    // Check if a local file was dropped
    if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
        const file = e.dataTransfer.files[0];
        if (file.type.startsWith('image/')) {
            const dt = new DataTransfer(); dt.items.add(file);
            document.getElementById('cover_image').files = dt.files;
            previewImage({ target: { files: [file] } });
            return;
        } else {
            alert('File harus berupa gambar!');
            return;
        }
    }
    
    // Check for external URL dropping (from another browser tab)
    let imageUrl = '';
    const htmlData = e.dataTransfer.getData('text/html');
    if (htmlData) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(htmlData, 'text/html');
        const img = doc.querySelector('img');
        if (img && img.src) imageUrl = img.src;
    }
    
    if (!imageUrl) {
        const uriList = e.dataTransfer.getData('text/uri-list');
        if (uriList) imageUrl = uriList.split('\n')[0].trim();
    }
    
    if (!imageUrl) {
        const textData = e.dataTransfer.getData('text/plain');
        if (textData && textData.match(/^https?:\/\//)) imageUrl = textData.trim();
    }
    
    if (imageUrl) {
        if (!imageUrl.startsWith('http://') && !imageUrl.startsWith('https://')) {
            alert('Format URL gambar tidak valid.');
            return;
        }
        
        document.getElementById('cover_image').value = ''; 
        document.getElementById('cover_image_url').value = imageUrl;
        document.getElementById('remove_cover_image').value = '0';
        
        const previewImg = document.getElementById('preview-img');
        previewImg.onerror = function() {
            alert('Gambar dari URL tidak dapat dimuat (mungkin diblokir oleh server asal). Silakan simpan ke komputer lalu upload.');
            clearImage();
            // Reset ke fallback default agar tidak loop error
            this.onerror = null; 
            this.src = 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22800%22%20height%3D%22400%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20fill%3D%22%23e2e8f0%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20fill%3D%22%2364748b%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%20text-anchor%3D%22middle%22%20dy%3D%22.3em%22%3EGambar%20Tidak%20Ditemukan%3C%2Ftext%3E%3C%2Fsvg%3E';
        };
        previewImg.src = imageUrl;
        
        document.getElementById('image-preview').style.display = 'block';
        document.getElementById('drop-zone').style.display = 'none';
    } else {
        alert('Tidak dapat mengenali format gambar yang ditarik.');
    }
}

function toggleVideoType(type) {
    document.getElementById('video-upload-section').style.display = type === 'upload' ? 'block' : 'none';
    document.getElementById('video-youtube-section').style.display = type === 'youtube' ? 'block' : 'none';
    document.getElementById('video-caption-section').style.display = type === 'none' ? 'none' : 'block';
}

// Tags
const selectedTags = new Set(@json($articleTagNames));
function toggleTag(el) {
    const name = el.dataset.name;
    if (selectedTags.has(name)) { selectedTags.delete(name); el.classList.remove('selected'); }
    else { selectedTags.add(name); el.classList.add('selected'); }
    renderTagInputs();
}
function renderTagInputs() {
    const c = document.getElementById('selected-tags-inputs');
    c.innerHTML = '';
    selectedTags.forEach(name => {
        const i = document.createElement('input');
        i.type='hidden'; i.name='tags[]'; i.value=name; c.appendChild(i);
    });
}
function addNewTag() {
    const input = document.getElementById('new-tag-input');
    const name = input.value.trim(); if (!name) return;
    selectedTags.add(name); renderTagInputs();
    const chips = document.querySelectorAll('#tag-container .tag-chip');
    for (const chip of chips) {
        if (chip.dataset.name === name) { chip.classList.add('selected'); input.value=''; return; }
    }
    const chip = document.createElement('span');
    chip.className='tag-chip selected'; chip.dataset.id='new'; chip.dataset.name=name;
    chip.textContent=name; chip.onclick=()=>toggleTag(chip);
    document.getElementById('tag-container').appendChild(chip);
    input.value='';
}
</script>
@endpush
