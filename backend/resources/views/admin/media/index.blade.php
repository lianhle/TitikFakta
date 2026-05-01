@extends('layouts.admin')
@section('title','Media Library')
@section('page-title','Media Library')
@section('page-subtitle','Upload dan kelola file gambar')

@push('styles')
<style>
    .media-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:1rem; }
    .media-item { position:relative; border-radius:10px; overflow:hidden; background:#f1f5f9; border:1px solid #e2e8f0; aspect-ratio:1; cursor:pointer; transition:transform 0.15s, box-shadow 0.15s; }
    .media-item:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,0.1); }
    .media-item img { width:100%; height:100%; object-fit:cover; display:block; }
    .media-item .overlay { position:absolute; inset:0; background:rgba(15,23,42,0.7); display:none; flex-direction:column; align-items:center; justify-content:center; gap:0.5rem; padding:0.5rem; opacity: 0; transition: opacity 0.2s; }
    .media-item:hover .overlay { display:flex; opacity: 1; }
    .media-item .filename { font-size:0.75rem; font-weight:600; color:#fff; text-align:center; word-break:break-all; line-height:1.3; }
    #upload-zone { border:2px dashed #e2e8f0; border-radius:12px; padding:3rem 2rem; text-align:center; cursor:pointer; transition:all 0.2s; margin-bottom:1.5rem; background:#f8fafc; }
    #upload-zone:hover { border-color:#c0392b; background:#fff5f5; }
    #upload-zone.drag-over { border-color:#c0392b; background:#fff5f5; transform:scale(1.02); }
    #upload-progress { display:none; margin-bottom:1rem; }
    .progress-bar { height:8px; background:#e2e8f0; border-radius:9999px; overflow:hidden; }
    .progress-fill { height:100%; background:linear-gradient(90deg,#c0392b,#e74c3c); transition:width 0.3s ease; }
</style>
@endpush

@section('content')
@if(session('success'))<div class="flash-msg flash-success">✓ {{ session('success') }}</div>@endif

{{-- Upload Zone --}}
<div class="card" style="padding:1.5rem; margin-bottom:1.5rem;">
    <h3 style="font-weight:600; font-size:0.95rem; color:#1e293b; margin-bottom:1rem;">Upload File Media Baru</h3>

    <div id="upload-zone"
         ondragover="handleDragOver(event)"
         ondragleave="handleDragLeave(event)"
         ondrop="handleDrop(event)"
         onclick="document.getElementById('file-input').click()">
        <svg style="width:3.5rem; height:3.5rem; color:#cbd5e1; margin:0 auto 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
        </svg>
        <p style="font-size:1rem; font-weight:600; color:#475569; margin-bottom:0.25rem;">Klik atau seret file ke area ini</p>
        <p style="font-size:0.8rem; color:#94a3b8;">Format: JPG, PNG, WebP, GIF, SVG (Maks. 10MB per file)</p>
        <input type="file" id="file-input" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" class="hidden" onchange="uploadFiles(this.files)">
    </div>

    <div id="upload-progress">
        <div style="display:flex; justify-content:space-between; font-size:0.85rem; font-weight:500; color:#475569; margin-bottom:0.5rem;">
            <span id="progress-label">Memulai upload...</span>
            <span id="progress-pct">0%</span>
        </div>
        <div class="progress-bar"><div class="progress-fill" id="progress-fill" style="width:0%"></div></div>
    </div>
</div>

{{-- Filter & Status --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem; flex-wrap:wrap; gap:1rem;">
    <form method="GET" style="display:flex; gap:0.75rem;">
        <input type="text" name="search" value="{{ request('search') }}" class="form-input" style="width:250px;" placeholder="Cari nama file media...">
        <button type="submit" class="btn btn-secondary">Cari</button>
        @if(request()->has('search'))<a href="{{ route('admin.media.index') }}" class="btn btn-secondary">Reset</a>@endif
    </form>
    <span style="font-size:0.85rem; font-weight:500; color:#64748b; background:#f1f5f9; padding:0.4rem 0.8rem; border-radius:6px;">Total: {{ $media->total() }} File Media</span>
</div>

{{-- Grid --}}
<div class="media-grid" id="media-grid" style="{{ $media->count() > 0 ? '' : 'display:none;' }}">
    @foreach($media as $item)
    <div class="media-item">
        @if(str_starts_with($item->mime_type ?? '', 'image/'))
            <img src="{{ Storage::disk('public')->url($item->file_path) }}" alt="{{ $item->alt_text }}" loading="lazy">
        @else
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#f8fafc;">
                <svg style="width:3rem; height:3rem; color:#94a3b8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        @endif
        
        <div class="overlay">
            <p class="filename">{{ Str::limit($item->original_name, 25) }}</p>
            <p style="font-size:0.7rem; color:#cbd5e1; margin-bottom:0.2rem;">{{ number_format($item->size/1024, 1) }} KB</p>
            
            <div style="display:flex; gap:0.5rem; margin-top:0.4rem;">
                <button type="button" onclick="copyUrl('{{ Storage::disk('public')->url($item->file_path) }}')"
                        style="background:rgba(255,255,255,0.2); border:none; color:#fff; padding:0.4rem 0.6rem; border-radius:6px; font-size:0.75rem; font-weight:500; cursor:pointer; transition:background 0.2s;">
                    Salin URL
                </button>
                <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gambar ini secara permanen?')" style="display:contents;">
                    @csrf @method('DELETE')
                    <button type="submit" style="background:#dc2626; border:none; color:#fff; padding:0.4rem 0.6rem; border-radius:6px; font-size:0.75rem; font-weight:500; cursor:pointer; transition:background 0.2s;">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div id="empty-state" class="card" style="padding:4rem 2rem; text-align:center; color:#94a3b8; {{ $media->count() > 0 ? 'display:none;' : '' }}">
    <svg style="width:4rem; height:4rem; color:#cbd5e1; margin:0 auto 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
    <p style="font-size:1.1rem; font-weight:600; color:#475569; margin-bottom:0.25rem;">Belum Ada File Gambar</p>
    <p style="font-size:0.85rem;">Mulai dengan mengupload gambar pertama Anda menggunakan area di atas.</p>
</div>

@if($media->hasPages())
    <div style="margin-top:1.5rem;">{{ $media->links() }}</div>
@endif

{{-- Copy Toast --}}
<div id="copy-toast" style="position:fixed; bottom:2rem; right:2rem; background:#10b981; color:#fff; padding:0.75rem 1.25rem; border-radius:8px; font-size:0.85rem; font-weight:600; display:none; z-index:9999; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);">
    ✓ URL Gambar Berhasil Disalin!
</div>
@endsection

@push('scripts')
<script>
function handleDragOver(e) {
    e.preventDefault();
    document.getElementById('upload-zone').classList.add('drag-over');
}
function handleDragLeave(e) {
    document.getElementById('upload-zone').classList.remove('drag-over');
}
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('upload-zone').classList.remove('drag-over');
    uploadFiles(e.dataTransfer.files);
}

async function uploadFiles(files) {
    if (!files || files.length === 0) return;
    
    // Filter gambar saja berdasarkan request maks 10MB
    const validFiles = Array.from(files).filter(file => file.type.startsWith('image/'));
    if (validFiles.length === 0) {
        alert("Hanya file gambar (JPG, PNG, WEBP, GIF, SVG) yang diperbolehkan.");
        return;
    }
    
    const grid = document.getElementById('media-grid');
    const emptyState = document.getElementById('empty-state');
    
    if (grid) grid.style.display = 'grid';
    if (emptyState) emptyState.style.display = 'none';

    const progress = document.getElementById('upload-progress');
    const fill     = document.getElementById('progress-fill');
    const pct      = document.getElementById('progress-pct');
    const label    = document.getElementById('progress-label');
    progress.style.display = 'block';
    
    let done = 0;
    
    for (let i = 0; i < validFiles.length; i++) {
        const file = validFiles[i];
        
        // Cek ukuran file (Maks 10MB)
        if (file.size > 10 * 1024 * 1024) {
            alert(`File ${file.name} terlalu besar. Maksimal 10MB.`);
            done++; continue;
        }

        label.textContent = `Mengupload: ${file.name}`;
        
        // 1. Buat Preview Visual Instan (Thumbnail) menggunakan URL.createObjectURL
        const tempId = 'preview-' + Date.now() + '-' + i;
        const previewUrl = URL.createObjectURL(file);
        
        // Card media sementara dengan gambar preview
        const previewHtml = `
        <div class="media-item" id="${tempId}" style="opacity:0.6; transition:opacity 0.3s; transform:scale(0.95);">
            <img src="${previewUrl}" loading="lazy">
            <div class="overlay" style="display:flex; opacity:1;">
                <svg class="animate-spin" style="width:2rem; height:2rem; color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <p class="filename" style="margin-top:0.5rem;">Mengupload...</p>
            </div>
        </div>`;
        
        grid.insertAdjacentHTML('afterbegin', previewHtml);

        const fd = new FormData();
        fd.append('file', file);
        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        
        try {
            // Proses upload backend (Fetch API, No Reload)
            const req = await fetch('{{ route("admin.media.store") }}', { 
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: fd 
            });
            const res = await req.json();
            
            const el = document.getElementById(tempId);
            
            if (res.success) {
                // 2. Ganti URL temporary dengan URL dari Server setelah berhasil
                el.style.opacity = '1';
                el.style.transform = 'scale(1)';
                
                const deleteUrl = '{{ url("admin/media") }}/' + res.id;
                const token = document.querySelector('meta[name="csrf-token"]').content;
                
                // 3. Render Card Media Final dengan Gambar Visual (Bukan Text Link)
                el.innerHTML = `
                    <img src="${res.url}" loading="lazy">
                    <div class="overlay">
                        <p class="filename">${res.filename.length > 25 ? res.filename.substring(0,25)+'...' : res.filename}</p>
                        <p style="font-size:0.7rem; color:#cbd5e1; margin-bottom:0.2rem;">${(file.size/1024).toFixed(1)} KB</p>
                        <div style="display:flex; gap:0.5rem; margin-top:0.4rem;">
                            <button type="button" onclick="copyUrl('${res.url}')" style="background:rgba(255,255,255,0.2); border:none; color:#fff; padding:0.4rem 0.6rem; border-radius:6px; font-size:0.75rem; font-weight:500; cursor:pointer; transition:background 0.2s;">
                                Salin URL
                            </button>
                            <form method="POST" action="${deleteUrl}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gambar ini secara permanen?')" style="display:contents;">
                                <input type="hidden" name="_token" value="${token}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" style="background:#dc2626; border:none; color:#fff; padding:0.4rem 0.6rem; border-radius:6px; font-size:0.75rem; font-weight:500; cursor:pointer; transition:background 0.2s;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>`;
            } else {
                el.remove();
            }
        } catch (e) {
            document.getElementById(tempId)?.remove();
        }
        
        done++;
        const p = Math.round((done / validFiles.length) * 100);
        fill.style.width = p + '%';
        pct.textContent  = p + '%';
    }
    
    label.textContent = '✓ Semua gambar berhasil diupload!';
    setTimeout(() => {
        progress.style.display = 'none';
        fill.style.width = '0%';
        pct.textContent = '0%';
        document.getElementById('file-input').value = ''; // Reset input
    }, 2000);
}

function copyUrl(url) {
    navigator.clipboard.writeText(url);
    const toast = document.getElementById('copy-toast');
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 2500);
}
</script>
@endpush
