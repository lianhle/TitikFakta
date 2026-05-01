<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Redaksi — TitikFakta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#c0392b',
                        brandDark: '#96281b',
                        ink: '#0f0e0d',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
        }
        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px;
            color: #fff;
            font-size: 0.9rem;
            transition: border-color 0.2s, background 0.2s;
            outline: none;
        }
        .input-field::placeholder { color: rgba(255,255,255,0.35); }
        .input-field:focus {
            border-color: #c0392b;
            background: rgba(255,255,255,0.1);
            box-shadow: 0 0 0 3px rgba(192,57,43,0.2);
        }
        .input-field.error { border-color: #ef4444; }
        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, #c0392b, #96281b);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            letter-spacing: 0.02em;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(192,57,43,0.4);
        }
        .btn-login:active { transform: translateY(0); }
    </style>
</head>
<body class="h-full bg-ink bg-noise flex items-center justify-center min-h-screen" style="background-color:#0f0e0d;">

    {{-- Background decorative elements --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full opacity-5" style="background: radial-gradient(circle, #c0392b, transparent);"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full opacity-5" style="background: radial-gradient(circle, #c0392b, transparent);"></div>
    </div>

    <div class="relative w-full max-w-md px-6">

        {{-- Logo & Branding --}}
        <div class="text-center mb-10">
            <a href="/" class="inline-block">
                <h1 class="font-display text-4xl font-black text-white tracking-tight">
                    Titik<span style="color:#c0392b;">Fakta</span>
                </h1>
            </a>
            <p class="mt-2 text-sm" style="color:rgba(255,255,255,0.4);">Portal Redaksi Internal</p>
        </div>

        {{-- Card --}}
        <div class="rounded-2xl p-8" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.08); backdrop-filter:blur(12px);">

            <h2 class="text-white font-semibold text-lg mb-1">Selamat Datang</h2>
            <p class="text-sm mb-6" style="color:rgba(255,255,255,0.45);">Masuk ke dashboard redaksi TitikFakta</p>

            {{-- Session Messages --}}
            @if(session('error'))
                <div class="mb-4 p-3 rounded-lg text-sm" style="background:rgba(239,68,68,0.15); border:1px solid rgba(239,68,68,0.3); color:#fca5a5;">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg text-sm" style="background:rgba(34,197,94,0.15); border:1px solid rgba(34,197,94,0.3); color:#86efac;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="login-form">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block text-xs font-medium mb-2" style="color:rgba(255,255,255,0.6);">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        placeholder="redaksi@titikfakta.id"
                        class="input-field {{ $errors->has('email') ? 'error' : '' }}"
                        required
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs" style="color:#f87171;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-5">
                    <label for="password" class="block text-xs font-medium mb-2" style="color:rgba(255,255,255,0.6);">Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="input-field pr-10 {{ $errors->has('password') ? 'error' : '' }}"
                            required
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2" style="color:rgba(255,255,255,0.4);">
                            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs" style="color:#f87171;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center mb-6">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded" style="accent-color:#c0392b;">
                    <label for="remember" class="ml-2 text-xs" style="color:rgba(255,255,255,0.5);">Ingat saya selama 30 hari</label>
                </div>

                <button type="submit" class="btn-login">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <p class="text-center mt-8 text-xs" style="color:rgba(255,255,255,0.2);">
            &copy; {{ date('Y') }} TitikFakta. Akses terbatas untuk redaksi.
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
 