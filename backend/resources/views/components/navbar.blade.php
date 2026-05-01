<header class="bg-ink text-paper sticky top-0 z-40 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            
            <!-- Logo & Brand -->
            <div class="flex-shrink-0 flex items-center">
                <a href="/" class="font-display font-black text-2xl tracking-tighter text-paper">
                    <span class="text-brand">Titik</span>Fakta
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-8 items-center">
                @if(isset($globalCategories))
                    @foreach($globalCategories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="text-sm font-semibold hover:text-brand transition-colors">{{ $category->name }}</a>
                    @endforeach
                @endif
                
                <!-- Search Icon -->
                <button aria-label="Search" id="desktop-search-btn" class="text-paper hover:text-brand transition-colors focus:outline-none relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold bg-brand text-paper hover:bg-brandDark transition-colors px-3 py-1.5 rounded">Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-paper hover:text-brand transition-colors">Login</a>
                @endauth
            </nav>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button aria-label="Search mobile" class="text-paper hover:text-brand transition-colors focus:outline-none mr-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
                <button type="button" class="text-paper hover:text-brand focus:outline-none" aria-controls="mobile-menu" aria-expanded="false" id="mobile-menu-btn">
                    <span class="sr-only">Open main menu</span>
                    <!-- Hamburger icon -->
                    <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Desktop Search Form (Hidden by default) -->
        <div id="desktop-search-form" class="hidden pb-4 pt-2 border-t border-grayDark">
            <form action="{{ route('search.index') }}" method="GET" class="relative max-w-3xl mx-auto flex items-center">
                <input type="text" name="q" placeholder="Ketik kata kunci untuk mencari..." class="w-full bg-grayDark text-paper border-none rounded-l-md px-4 py-2 focus:ring-2 focus:ring-brand outline-none" required>
                <button type="submit" class="bg-brand text-paper px-4 py-2 rounded-r-md hover:bg-brandDark transition-colors">Cari</button>
            </form>
        </div>
    </div>

    <!-- Mobile Menu Drawer (hidden by default) -->
    <div class="md:hidden hidden fixed inset-0 z-50 flex" id="mobile-menu">
        <div class="fixed inset-0 bg-ink/80 transition-opacity" aria-hidden="true" id="mobile-menu-overlay"></div>
        <div class="relative flex-1 flex flex-col max-w-xs w-full bg-ink text-paper h-full shadow-xl transform -translate-x-full transition-transform duration-300 ease-in-out" id="mobile-menu-drawer">
            <div class="absolute top-0 right-0 -mr-12 pt-4">
                <button type="button" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" id="close-mobile-menu-btn">
                    <span class="sr-only">Close sidebar</span>
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="pt-5 pb-4 px-4 border-b border-grayDark">
                <div class="flex-shrink-0 flex items-center">
                    <span class="font-display font-black text-2xl tracking-tighter text-paper">
                        <span class="text-brand">Titik</span>Fakta
                    </span>
                </div>
            </div>
            
            <div class="mt-5 flex-1 h-0 overflow-y-auto">
                <nav class="px-2 space-y-1">
                    @if(isset($globalCategories))
                        @foreach($globalCategories as $category)
                        <a href="{{ route('category.show', $category->slug) }}" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-grayDark hover:text-white">{{ $category->name }}</a>
                        @endforeach
                    @endif
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-grayDark hover:text-white mt-4 border-t border-grayDark pt-4">Berita Terbaru</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-grayDark hover:text-white">Terpopuler</a>
                    
                    <!-- Mobile Search Form -->
                    <div class="mt-4 px-3 py-2 border-t border-grayDark pt-4">
                        <form action="{{ route('search.index') }}" method="GET" class="flex">
                            <input type="text" name="q" placeholder="Cari..." class="w-full bg-grayDark text-paper border-none rounded-l-md px-3 py-2 focus:ring-2 focus:ring-brand outline-none" required>
                            <button type="submit" class="bg-brand text-paper px-3 py-2 rounded-r-md">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-brand hover:bg-grayDark mt-4 border-t border-grayDark pt-4">Dasbor Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-grayLight hover:bg-grayDark mt-4 border-t border-grayDark pt-4">Login Redaksi</a>
                    @endauth
                </nav>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const closeMobileMenuBtn = document.getElementById('close-mobile-menu-btn');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');

        function openMenu() {
            mobileMenu.classList.remove('hidden');
            // small delay to allow display block to apply before transforming
            setTimeout(() => {
                mobileMenuDrawer.classList.remove('-translate-x-full');
            }, 10);
        }

        function closeMenu() {
            mobileMenuDrawer.classList.add('-translate-x-full');
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
            }, 300);
        }

        if(mobileMenuBtn) mobileMenuBtn.addEventListener('click', openMenu);
        if(closeMobileMenuBtn) closeMobileMenuBtn.addEventListener('click', closeMenu);
        if(mobileMenuOverlay) mobileMenuOverlay.addEventListener('click', closeMenu);

        // Desktop Search Toggle
        const desktopSearchBtn = document.getElementById('desktop-search-btn');
        const desktopSearchForm = document.getElementById('desktop-search-form');
        const mobileSearchBtn = document.querySelector('button[aria-label="Search mobile"]');

        if(desktopSearchBtn) {
            desktopSearchBtn.addEventListener('click', function() {
                desktopSearchForm.classList.toggle('hidden');
                if(!desktopSearchForm.classList.contains('hidden')) {
                    desktopSearchForm.querySelector('input').focus();
                }
            });
        }

        if(mobileSearchBtn) {
            mobileSearchBtn.addEventListener('click', function() {
                openMenu();
                setTimeout(() => {
                    const mobileInput = mobileMenuDrawer.querySelector('input[name="q"]');
                    if(mobileInput) mobileInput.focus();
                }, 300);
            });
        }
    });
</script>
