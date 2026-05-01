@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas redaksi')

@section('content')

{{-- Flash Messages --}}
@if(session('success'))
    <div class="flash-msg flash-success">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

{{-- ── Stat Cards ─────────────────────────────────────────────────────────── --}}
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:1rem; margin-bottom:1.5rem;">

    @php
    $statCards = [
        ['label'=>'Total Artikel',   'value'=>$stats['total'],     'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color'=>'#3b82f6', 'bg'=>'#eff6ff'],
        ['label'=>'Tayang',          'value'=>$stats['published'], 'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',                                                                            'color'=>'#10b981', 'bg'=>'#f0fdf4'],
        ['label'=>'Draft',           'value'=>$stats['draft'],     'icon'=>'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z', 'color'=>'#64748b', 'bg'=>'#f8fafc'],
        ['label'=>'Menunggu Review', 'value'=>$stats['pending'],   'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',                                                                              'color'=>'#f59e0b', 'bg'=>'#fffbeb'],
        ['label'=>'Sedang Direview', 'value'=>$stats['in_review'], 'icon'=>'M15 12a3 3 0 11-6 0 3 3 0 016 0z',                                                                                         'color'=>'#6366f1', 'bg'=>'#eef2ff'],
        ['label'=>'Terjadwal',       'value'=>$stats['scheduled'], 'icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',                                'color'=>'#8b5cf6', 'bg'=>'#f5f3ff'],
    ];
    @endphp

    @foreach($statCards as $card)
    <div class="card" style="padding:1.25rem;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
            <p style="font-size:0.75rem; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em;">
                {{ $card['label'] }}
            </p>
            <div style="width:2rem; height:2rem; border-radius:8px; background:{{ $card['bg'] }}; display:flex; align-items:center; justify-content:center;">
                <svg style="width:1rem; height:1rem; color:{{ $card['color'] }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
        </div>
        <p style="font-size:2rem; font-weight:700; color:#0f172a; line-height:1;">{{ number_format($card['value']) }}</p>
    </div>
    @endforeach

</div>

{{-- ── Two Column Layout ──────────────────────────────────────────────────── --}}
<div style="display:grid; grid-template-columns:2fr 1fr; gap:1.5rem;">

    {{-- Recent Articles --}}
    <div class="card" style="overflow:hidden;">
        <div style="padding:1rem 1.25rem; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between;">
            <h3 style="font-weight:600; font-size:0.9rem; color:#1e293b;">Artikel Terbaru</h3>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Penulis</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentArticles as $article)
                <tr>
                    <td>
                        <a href="{{ route('admin.articles.edit', $article) }}"
                           style="color:#1e293b; font-weight:500; text-decoration:none;"
                           class="hover:text-brand">
                            {{ Str::limit($article->title, 45) }}
                        </a>
                    </td>
                    <td>
                        @if($article->category)
                            <span style="font-size:0.75rem; color:#64748b;">{{ $article->category->name }}</span>
                        @else
                            <span style="font-size:0.75rem; color:#cbd5e1;">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="status-badge status-{{ $article->status }}">
                            {{ ucfirst(str_replace('_',' ',$article->status)) }}
                        </span>
                    </td>
                    <td style="font-size:0.8rem; color:#64748b;">
                        {{ $article->author->name ?? '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:#94a3b8; padding:2rem;">
                        Belum ada artikel. <a href="{{ route('admin.articles.create') }}" style="color:#c0392b;">Buat artikel pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Right column --}}
    <div style="display:flex; flex-direction:column; gap:1rem;">

        {{-- Quick Stats --}}
        <div class="card" style="padding:1.25rem;">
            <h3 style="font-weight:600; font-size:0.9rem; color:#1e293b; margin-bottom:1rem;">Ringkasan</h3>
            <div style="display:flex; flex-direction:column; gap:0.75rem;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:0.8rem; color:#64748b;">👥 Pengguna Aktif</span>
                    <span style="font-weight:600; font-size:0.9rem; color:#1e293b;">{{ $totalUsers }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:0.8rem; color:#64748b;">🗂️ Kategori</span>
                    <span style="font-weight:600; font-size:0.9rem; color:#1e293b;">{{ $totalCategories }}</span>
                </div>
            </div>
        </div>

        {{-- Popular Articles --}}
        <div class="card" style="overflow:hidden;">
            <div style="padding:1rem 1.25rem; border-bottom:1px solid #f1f5f9;">
                <h3 style="font-weight:600; font-size:0.9rem; color:#1e293b;">🔥 Terpopuler</h3>
            </div>
            <div style="padding:0.5rem 0;">
                @forelse($popularArticles as $i => $article)
                <div style="display:flex; align-items:flex-start; gap:0.75rem; padding:0.75rem 1.25rem;">
                    <span style="font-size:0.75rem; font-weight:700; color:#94a3b8; min-width:1.2rem;">{{ $i+1 }}</span>
                    <div>
                        <p style="font-size:0.82rem; font-weight:500; color:#1e293b; line-height:1.4;">
                            {{ Str::limit($article->title, 50) }}
                        </p>
                        <p style="font-size:0.72rem; color:#94a3b8; margin-top:0.2rem;">
                            {{ number_format($article->view_count) }} tayangan
                        </p>
                    </div>
                </div>
                @empty
                <p style="text-align:center; padding:1.5rem; font-size:0.8rem; color:#94a3b8;">Belum ada data</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection
