<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CMS') — TitikFakta Redaksi</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand:     '#c0392b',
                        brandDk:   '#96281b',
                        sidebar:   '#0f172a',
                        sidebarHover: '#1e293b',
                        canvas:    '#f1f5f9',
                    },
                    fontFamily: {
                        sans:    ['Inter', 'system-ui', 'sans-serif'],
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }

        /* ── Sidebar ─────────────────────────────────── */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
            transition: transform 0.3s ease;
        }
        #sidebar .logo-area {
            padding: 1.5rem 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        #sidebar .nav-section-label {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
            padding: 1.25rem 1.25rem 0.5rem;
        }
        #sidebar a.nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 1.25rem;
            color: rgba(255,255,255,0.55);
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
            margin: 0.1rem 0.75rem;
            transition: all 0.15s;
            text-decoration: none;
        }
        #sidebar a.nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.07);
        }
        #sidebar a.nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(192,57,43,0.8), rgba(150,40,27,0.9));
            box-shadow: 0 2px 10px rgba(192,57,43,0.3);
        }
        #sidebar a.nav-link svg { width: 1rem; height: 1rem; flex-shrink: 0; }

        /* ── Main content ────────────────────────────── */
        #main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ──────────────────────────────────── */
        #topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        /* ── Status badges ───────────────────────────── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .status-draft           { background:#f1f5f9; color:#64748b; }
        .status-pending_review  { background:#fef9c3; color:#854d0e; }
        .status-in_review       { background:#dbeafe; color:#1e40af; }
        .status-revision_needed { background:#ffedd5; color:#9a3412; }
        .status-approved        { background:#dcfce7; color:#166534; }
        .status-scheduled       { background:#ede9fe; color:#6d28d9; }
        .status-published       { background:#d1fae5; color:#065f46; }
        .status-correction      { background:#fee2e2; color:#991b1b; }
        .status-archived        { background:#f1f5f9; color:#334155; }

        /* ── Alert flash ─────────────────────────────── */
        .flash-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
        .flash-error   { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
        .flash-msg {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ── Card ────────────────────────────────────── */
        .card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        /* ── Table ───────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .data-table td {
            padding: 0.875rem 1rem;
            font-size: 0.875rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #f8fafc; }

        /* ── Btn ─────────────────────────────────────── */
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 1rem; border-radius: 7px; font-size: 0.85rem; font-weight: 500; cursor: pointer; transition: all 0.15s; border: none; text-decoration: none; }
        .btn-primary { background: #c0392b; color: #fff; }
        .btn-primary:hover { background: #96281b; box-shadow: 0 4px 14px rgba(192,57,43,0.35); }
        .btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .btn-secondary:hover { background: #e2e8f0; }
        .btn-danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .btn-danger:hover { background: #fee2e2; }
        .btn-sm { padding: 0.35rem 0.65rem; font-size: 0.78rem; }

        /* ── Form ────────────────────────────────────── */
        .form-label { display: block; font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 0.375rem; }
        .form-input {
            width: 100%;
            padding: 0.6rem 0.875rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #1e293b;
            background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }
        .form-input:focus { border-color: #c0392b; box-shadow: 0 0 0 3px rgba(192,57,43,0.12); }
        .form-input.is-invalid { border-color: #ef4444; }
        .form-error { font-size: 0.75rem; color: #ef4444; margin-top: 0.25rem; }
        .form-hint  { font-size: 0.75rem; color: #94a3b8; margin-top: 0.25rem; }

        /* ── Scrollbar Hide ──────────────────────────── */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        /* ── Responsive sidebar ──────────────────────── */
        @media (max-width: 1024px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main-wrapper { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body class="h-full">

{{-- ════════════════════════════════ SIDEBAR ════════════════════════════════ --}}
<aside id="sidebar">
    {{-- Logo --}}
    <div class="logo-area">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-white no-underline">
            <span class="font-display font-black text-2xl tracking-tight">
                Titik<span style="color:#c0392b;">Fakta</span>
            </span>
        </a>
        <p class="text-xs mt-0.5" style="color:rgba(255,255,255,0.3);">Dasbor Redaksi</p>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-2">

        <div class="nav-section-label">Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <div class="nav-section-label">Konten</div>

        <a href="{{ route('admin.articles.index') }}"
           class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Artikel
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Kategori
        </a>

        <a href="{{ route('admin.tags.index') }}"
           class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
            </svg>
            Tag
        </a>

    

        @if(auth()->user()->isAdmin())
        <div class="nav-section-label">Manajemen</div>

        <a href="{{ route('admin.users.index') }}"
           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Pengguna
        </a>

        <a href="{{ route('admin.settings.index') }}"
           class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Pengaturan
        </a>
        @endif
    </nav>

    {{-- User info at bottom --}}
    <div style="padding:1rem 1.25rem; border-top:1px solid rgba(255,255,255,0.06);">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background: linear-gradient(135deg,#c0392b,#96281b);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-xs font-medium truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs truncate" style="color:rgba(255,255,255,0.35);">
                    {{ auth()->user()->role->name ?? 'Staff' }}
                </p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout"
                        class="p-1.5 rounded-lg transition-colors"
                        style="color:rgba(255,255,255,0.35);"
                        onmouseover="this.style.color='#fff';this.style.background='rgba(255,255,255,0.08)'"
                        onmouseout="this.style.color='rgba(255,255,255,0.35)';this.style.background='transparent'">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- ══════════════════════════════ MAIN WRAPPER ══════════════════════════════ --}}
<div id="main-wrapper">

    {{-- Topbar --}}
    <header id="topbar">
        <div class="flex items-center gap-3">
            {{-- Mobile sidebar toggle --}}
            <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100"
                    onclick="document.getElementById('sidebar').classList.toggle('open')">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Breadcrumb / Page Title --}}
            <div>
                <h2 class="font-semibold text-slate-800 text-sm">@yield('page-title', 'Dashboard')</h2>
                <p class="text-xs text-slate-400">@yield('page-subtitle', 'TitikFakta Redaksi')</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            {{-- Live date --}}
            <span class="text-xs text-slate-400 hidden sm:block" id="live-date"></span>

            {{-- Quick action --}}
            <a href="{{ route('admin.articles.create') }}"
               class="btn btn-primary btn-sm hidden sm:inline-flex">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Artikel Baru
            </a>

            {{-- View site --}}
            <a href="/" target="_blank" title="Lihat Situs"
               class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </header>

    {{-- Page Content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer style="padding:1rem 1.5rem; border-top:1px solid #e2e8f0; text-align:center;">
        <p class="text-xs text-slate-400">
            &copy; {{ date('Y') }} TitikFakta — CMS v1.0
        </p>
    </footer>
</div>

{{-- Mobile overlay --}}
<div id="sidebar-overlay" class="lg:hidden fixed inset-0 bg-black/50 z-40 hidden"
     onclick="document.getElementById('sidebar').classList.remove('open'); this.classList.add('hidden')">
</div>

<script>
    // Live date in topbar
    function updateDate() {
        const el = document.getElementById('live-date');
        if (el) {
            const now = new Date();
            el.textContent = now.toLocaleDateString('id-ID', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
            });
        }
    }
    updateDate();

    // Mobile sidebar overlay
    document.getElementById('sidebar-toggle')?.addEventListener('click', function () {
        document.getElementById('sidebar-overlay').classList.toggle('hidden');
    });
</script>

@stack('scripts')
</body>
</html>
