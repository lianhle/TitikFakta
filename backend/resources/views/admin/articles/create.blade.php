@extends('layouts.admin')

@section('title', 'Buat Artikel Baru')
@section('page-title', 'Buat Artikel Baru')
@section('page-subtitle', 'Tulis dan simpan artikel berita')

@push('styles')
<style>
    #editor-body { min-height: 400px; }
    .tag-chip {
        display: inline-flex; align-items: center; gap: 0.3rem;
        background: #f1f5f9; color: #475569; border-radius: 9999px;
        padding: 0.25rem 0.6rem; font-size: 0.78rem; font-weight: 500;
        cursor: pointer; transition: background 0.15s;
    }
    .tag-chip:hover { background: #fee2e2; color: #b91c1c; }
    .tag-chip.selected { background: #c0392b; color: #fff; }
    .sidebar-panel { background:#f8fafc; border-radius:10px; border:1px solid #e2e8f0; padding:1rem; margin-bottom:1rem; }
    .sidebar-panel h4 { font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:0.75rem; }
    .char-count { font-size:0.7rem; color:#94a3b8; text-align:right; margin-top:0.2rem; }
    .char-count.warn { color:#f59e0b; }
    .char-count.danger { color:#ef4444; }
</style>
@endpush

@section('content')

<form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" id="article-form">
@csrf

<div style="display:grid; grid-template-columns:1fr 300px; gap:1.5rem; align-items:start;">

    {{-- ── Left: Main Content ─────────────────────────────────────────── --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        {{-- Title --}}
        <div class="card" style="padding:1.25rem;">
            <label class="form-label" for="title">Judul Artikel <span style="color:#ef4444;">*</span></label>
            <textarea name="title" id="title" rows="2"
                      class="form-input {{ $errors->has('title') ? 'is-invalid' : '' }}"
                      placeholder="Tulis judul artikel yang menarik dan informatif..."
                      oninput="updateCharCount(this,'title-count',255)"
                      style="resize:none; font-size:1.1rem; font-weight:600; line-height:1.4;">{{ old('title') }}</textarea>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.25rem;">
                @error('title') <p class="form-error">{{ $message }}</p> @else <span></span> @enderror
                <span class="char-count" id="title-count">0/255</span>
            </div>
        </div>

        {{-- Excerpt --}}
        <div class="card" style="padding:1.25rem;">
            <label class="form-label" for="excerpt">Ringkasan / Excerpt</label>
            <textarea name="excerpt" id="excerpt" rows="3"
                      class="form-input {{ $errors->has('excerpt') ? 'is-invalid' : '' }}"
                      placeholder="Ringkasan singkat artikel yang akan tampil di listing..."
                      oninput="updateCharCount(this,'excerpt-count',500)"
                      style="resize:vertical;">{{ old('excerpt') }}</textarea>
            <div style="display:flex; justify-content:space-between; margin-top:0.25rem;">
                @error('excerpt') <p class="form-error">{{ $message }}</p> @else <span></span> @enderror
                <span class="char-count" id="excerpt-count">0/500</span>
            </div>
        </div>

        {{-- Body --}}
        <div class="card" style="padding:1.25rem;">
            <label class="form-label">Isi Artikel <span style="color:#ef4444;">*</span></label>
            <textarea name="body" id="article-body" class="form-input {{ $errors->has('body') ? 'is-invalid' : '' }}"
                      style="min-height:400px; resize:vertical; font-family: 'Source Serif 4', serif; font-size:1rem; line-height:1.7;">{{ old('body') }}</textarea>
            @error('body') <p class="form-error">{{ $message }}</p> @enderror
            <p class="form-hint">Gunakan editor di atas atau tulis HTML langsung. TinyMCE akan aktif otomatis.</p>
        </div>

        {{-- Cover Image --}}
        <div class="card" style="padding:1.25rem;">
            <label class="form-label">Gambar Cover</label>

            <input type="file" id="cover_image" name="cover_image" accept="image/*" style="display:none;" onchange="previewImage(event)">
            <input type="hidden" name="cover_image_url" id="cover_image_url" value="{{ old('cover_image_url', '') }}">

            <div id="drop-zone"
                 style="border:2px dashed #e2e8f0; border-radius:10px; padding:2rem; text-align:center; cursor:pointer; transition:border-color 0.2s, background 0.2s; {{ old('cover_image_url') ? 'display:none;' : 'display:block;' }}"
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

            <div id="image-preview" style="display:{{ old('cover_image_url') ? 'block' : 'none' }}; margin-top:0.5rem; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;">
                <img id="preview-img" src="{{ old('cover_image_url', '') }}"
                     style="width:100%; display:block; object-fit:cover; max-height:300px; min-height:180px; background:#f1f5f9;"
                     onerror="this.onerror=null;this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22800%22%20height%3D%22400%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20fill%3D%22%23e2e8f0%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20fill%3D%22%2364748b%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%20text-anchor%3D%22middle%22%20dy%3D%22.3em%22%3EGambar%20Tidak%20Ditemukan%3C%2Ftext%3E%3C%2Fsvg%3E';">
                <div style="display:flex; gap:0.5rem; padding:0.6rem 0.75rem; background:rgba(15,23,42,0.75); align-items:center;">
                    <button type="button" onclick="document.getElementById('cover_image').click()"
                            style="flex:1; background:#3b82f6; border:none; color:#fff; padding:0.4rem 0.75rem; border-radius:6px; font-size:0.8rem; font-weight:600; cursor:pointer;">
                        🔄 Ganti Gambar
                    </button>
                    <button type="button" onclick="clearImage()"
                            style="flex:1; background:#ef4444; border:none; color:#fff; padding:0.4rem 0.75rem; border-radius:6px; font-size:0.8rem; font-weight:600; cursor:pointer;">
                        🗑 Hapus Gambar
                    </button>
                </div>
            </div>

            <div style="margin-top:0.75rem;">
                <label class="form-label">Caption Gambar</label>
                <input type="text" name="cover_caption" class="form-input" placeholder="Sumber / keterangan gambar..." value="{{ old('cover_caption') }}">
            </div>
        </div>

        {{-- Video --}}
        <div class="card" style="padding:1.25rem;">
            <label class="form-label">Video Berita (Opsional)</label>
            <div style="margin-bottom:1rem; display:flex; gap:1.5rem;">
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="radio" name="video_type" value="none" {{ old('video_type', 'none') == 'none' ? 'checked' : '' }} onchange="toggleVideoType(this.value)" style="accent-color:#c0392b;"> Tidak Ada
                </label>
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="radio" name="video_type" value="upload" {{ old('video_type') == 'upload' ? 'checked' : '' }} onchange="toggleVideoType(this.value)" style="accent-color:#c0392b;"> Upload Video
                </label>
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="radio" name="video_type" value="youtube" {{ old('video_type') == 'youtube' ? 'checked' : '' }} onchange="toggleVideoType(this.value)" style="accent-color:#c0392b;"> YouTube
                </label>
            </div>

            <div id="video-upload-section" style="display:{{ old('video_type') == 'upload' ? 'block' : 'none' }}; margin-bottom:1rem;">
                <label class="form-label">File Video</label>
                <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime" class="form-input" style="padding:0.5rem; background:#fff;">
                <p class="form-hint" style="margin-top:0.25rem;">Format MP4, WebM, MOV. Maksimal 100MB.</p>
                @error('video_file') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div id="video-youtube-section" style="display:{{ old('video_type') == 'youtube' ? 'block' : 'none' }}; margin-bottom:1rem;">
                <label class="form-label">URL YouTube</label>
                <input type="url" name="video_url" class="form-input {{ $errors->has('video_url') ? 'is-invalid' : '' }}" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('video_url') }}">
                <p class="form-hint" style="margin-top:0.25rem;">Contoh: https://www.youtube.com/watch?v=xxxx atau https://youtu.be/xxxx</p>
                @error('video_url') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div id="video-caption-section" style="display:{{ old('video_type') && old('video_type') != 'none' ? 'block' : 'none' }};">
                <label class="form-label">Caption Video</label>
                <input type="text" name="video_caption" class="form-input" placeholder="Sumber atau keterangan video..." value="{{ old('video_caption') }}">
            </div>
        </div>

    </div>

    {{-- ── Right: Sidebar Panel ────────────────────────────────────────── --}}
    <div style="position: sticky; top: 84px; align-self: start; max-height: calc(100vh - 108px); overflow-y: auto; padding-right: 0.5rem;" class="scrollbar-hide">

        {{-- Publish Panel --}}
        <div class="card" style="padding:1.25rem; margin-bottom:1rem;">
            <h4 style="font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin-bottom:0.75rem;">Publikasi</h4>

            <div style="margin-bottom:0.875rem;">
                <label class="form-label" for="status">Status <span style="color:#ef4444;">*</span></label>
                <select name="status" id="status" class="form-input" onchange="handleStatusChange(this.value)">
                    @foreach($statuses as $key => $s)
                        <option value="{{ $key }}" {{ old('status','draft')==$key ? 'selected' : '' }}>
                            {{ $s['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="scheduled-field" style="display:none; margin-bottom:0.875rem;">
                <label class="form-label" for="scheduled_at">Jadwal Terbit</label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                       class="form-input" value="{{ old('scheduled_at') }}">
            </div>

            {{-- Category --}}
            <div style="margin-bottom:0.875rem;">
                <label class="form-label" for="category_id">Kategori <span style="color:#ef4444;">*</span></label>
                <select name="category_id" id="category_id" class="form-input {{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            {{-- Flags --}}
            <div style="display:flex; flex-direction:column; gap:0.5rem; padding:0.75rem; background:#f8fafc; border-radius:8px; margin-bottom:0.875rem;">
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-size:0.85rem; color:#475569;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} style="accent-color:#c0392b; width:16px; height:16px;">
                    ⭐ Artikel Pilihan (Featured)
                </label>
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-size:0.85rem; color:#475569;">
                    <input type="checkbox" name="is_breaking" value="1" {{ old('is_breaking') ? 'checked' : '' }} style="accent-color:#c0392b; width:16px; height:16px;">
                    🔴 Breaking News
                </label>
            </div>

            <div style="display:flex; flex-direction:column; gap:0.5rem;">
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    Simpan Artikel
                </button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary" style="width:100%; justify-content:center;">
                    Batal
                </a>
            </div>
        </div>

        {{-- Tags --}}
        <div class="sidebar-panel">
            <h4>Tag</h4>
            <div id="tag-container" style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:0.75rem;">
                @foreach($tags as $tag)
                    <span class="tag-chip" data-id="{{ $tag->id }}" data-name="{{ $tag->name }}"
                          onclick="toggleTag(this)">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
            <div id="selected-tags-inputs"></div>
            <input type="text" id="new-tag-input" class="form-input"
                   placeholder="Tambah tag baru..." style="font-size:0.8rem;"
                   onkeypress="if(event.key==='Enter'){event.preventDefault();addNewTag();}">
            <p class="form-hint">Tekan Enter untuk tambah tag baru</p>
        </div>

        {{-- SEO --}}
        <div class="sidebar-panel">
            <h4>SEO</h4>
            <div style="margin-bottom:0.75rem;">
                <label class="form-label" for="seo_title">Meta Title</label>
                <input type="text" name="seo_title" id="seo_title" class="form-input"
                       placeholder="Judul untuk mesin pencari..." value="{{ old('seo_title') }}"
                       maxlength="70" oninput="updateCharCount(this,'seo-title-count',70)">
                <div style="text-align:right;"><span class="char-count" id="seo-title-count">0/70</span></div>
            </div>
            <div>
                <label class="form-label" for="seo_desc">Meta Description</label>
                <textarea name="seo_desc" id="seo_desc" rows="3" class="form-input"
                          placeholder="Deskripsi singkat untuk hasil pencarian Google..."
                          maxlength="160" oninput="updateCharCount(this,'seo-desc-count',160)"
                          style="resize:none;">{{ old('seo_desc') }}</textarea>
                <div style="text-align:right;"><span class="char-count" id="seo-desc-count">0/160</span></div>
            </div>
        </div>
    </div>

</div>

</form>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#article-body',
    plugins: 'autolink lists link image charmap preview anchor searchreplace fullscreen insertdatetime media table code wordcount',
    toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image | fullscreen code',
    height: 450,
    skin: 'oxide',
    content_css: 'default',
    menubar: false,
    statusbar: true,
    branding: false,
    content_style: "body { font-family: 'Source Serif 4', Georgia, serif; font-size: 16px; line-height: 1.7; color: #1e293b; padding: 1rem; }",
    images_upload_url: '{{ route("admin.media.store") }}',
    images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
        const formData = new FormData();
        formData.append('file', blobInfo.blob(), blobInfo.filename());
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        fetch('{{ route("admin.media.store") }}', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(d => { if(d.success) resolve(d.url); else reject('Upload gagal'); })
            .catch(() => reject('Upload gagal'));
    })
});

function updateCharCount(el, countId, max) {
    const len = el.value.length;
    const el2 = document.getElementById(countId);
    el2.textContent = len + '/' + max;
    el2.className = 'char-count' + (len > max*0.9 ? ' warn' : '') + (len >= max ? ' danger' : '');
}

function handleStatusChange(val) {
    document.getElementById('scheduled-field').style.display = val === 'scheduled' ? 'block' : 'none';
}

function previewImage(e) {
    const file = e.target.files[0];
    if (!file) return;
    if (!file.type.startsWith('image/')) { alert('File harus berupa gambar!'); document.getElementById('cover_image').value=''; return; }
    if (file.size > 5 * 1024 * 1024) { alert('Ukuran file maksimal 5MB!'); document.getElementById('cover_image').value=''; return; }
    document.getElementById('cover_image_url').value = '';
    const previewUrl = URL.createObjectURL(file);
    document.getElementById('preview-img').src = previewUrl;
    document.getElementById('image-preview').style.display = 'block';
    document.getElementById('drop-zone').style.display = 'none';
}

function clearImage() {
    document.getElementById('cover_image').value = '';
    document.getElementById('cover_image_url').value = '';
    document.getElementById('preview-img').src = '';
    document.getElementById('image-preview').style.display = 'none';
    document.getElementById('drop-zone').style.display = 'block';
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('drop-zone').style.borderColor = '#e2e8f0';
    document.getElementById('drop-zone').style.background = '';

    // Local file drop
    if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
        const file = e.dataTransfer.files[0];
        if (!file.type.startsWith('image/')) { alert('File harus berupa gambar!'); return; }
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('cover_image').files = dt.files;
        previewImage({ target: { files: [file] } });
        return;
    }

    // External URL drop
    let imageUrl = '';
    const htmlData = e.dataTransfer.getData('text/html');
    if (htmlData) {
        const doc = new DOMParser().parseFromString(htmlData, 'text/html');
        const img = doc.querySelector('img');
        if (img && img.src) imageUrl = img.src;
    }
    if (!imageUrl) {
        const uri = e.dataTransfer.getData('text/uri-list');
        if (uri) imageUrl = uri.split('\n')[0].trim();
    }
    if (!imageUrl) {
        const txt = e.dataTransfer.getData('text/plain');
        if (txt && /^https?:\/\//.test(txt)) imageUrl = txt.trim();
    }
    if (imageUrl && imageUrl.startsWith('http')) {
        document.getElementById('cover_image').value = '';
        document.getElementById('cover_image_url').value = imageUrl;
        const previewImg = document.getElementById('preview-img');
        previewImg.onerror = function() {
            alert('Gambar dari URL tidak bisa dimuat. Silakan simpan dulu lalu upload.');
            clearImage();
            this.onerror = null;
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

// Tag management
const selectedTags = new Set();
function toggleTag(el) {
    const id = el.dataset.id, name = el.dataset.name;
    if (selectedTags.has(name)) {
        selectedTags.delete(name);
        el.classList.remove('selected');
    } else {
        selectedTags.add(name);
        el.classList.add('selected');
    }
    renderTagInputs();
}
function renderTagInputs() {
    const container = document.getElementById('selected-tags-inputs');
    container.innerHTML = '';
    selectedTags.forEach(name => {
        const input = document.createElement('input');
        input.type = 'hidden'; input.name = 'tags[]'; input.value = name;
        container.appendChild(input);
    });
}
function addNewTag() {
    const input = document.getElementById('new-tag-input');
    const name = input.value.trim();
    if (!name) return;
    selectedTags.add(name);
    renderTagInputs();
    // Add chip if not exists
    const chips = document.querySelectorAll('#tag-container .tag-chip');
    for (const chip of chips) {
        if (chip.dataset.name === name) { chip.classList.add('selected'); input.value=''; return; }
    }
    const chip = document.createElement('span');
    chip.className = 'tag-chip selected';
    chip.dataset.id = 'new'; chip.dataset.name = name;
    chip.textContent = name;
    chip.onclick = () => toggleTag(chip);
    document.getElementById('tag-container').appendChild(chip);
    input.value = '';
}
</script>
@endpush
