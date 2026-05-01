<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TitikFakta')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=IBM+Plex+Mono:wght@400;500&family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;0,8..60,600;1,8..60,400&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (CDN for Dev, will be replaced with Vite build in Production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#0f0e0d',
                        paper: '#faf8f4',
                        cream: '#f2ede4',
                        brand: '#c0392b',
                        brandDark: '#96281b',
                        gold: '#b8860b',
                        grayLight: '#e8e2d8',
                        grayMid: '#9c9488',
                        grayDark: '#4a4540',
                        blueLink: '#1a4f7a',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        serif: ['"Source Serif 4"', 'Georgia', 'serif'],
                        mono: ['"IBM Plex Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: theme('colors.paper');
            color: theme('colors.ink');
        }
        
        /* Utility Classes from PRD */
        .badge {
            font-family: theme('fontFamily.mono');
            font-size: 0.62rem;
            letter-spacing: 1px;
            padding: 0.15rem 0.5rem;
            border-radius: 2px;
            text-transform: uppercase;
            white-space: nowrap;
        }
    </style>
</head>
<body class="font-serif antialiased flex flex-col min-h-screen">
    
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Breaking News (Conditional) -->
    @hasSection('breaking-news')
        <div class="bg-brand text-paper text-sm font-mono py-2 px-4 flex items-center justify-center">
            <span class="font-bold mr-2">BREAKING NEWS:</span>
            @yield('breaking-news')
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')



</body>
</html>
