@php
    $profile = \App\Models\VillageProfile::first();
@endphp

<nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between h-16">

            <!-- LOGO -->
            <div class="flex items-center gap-3">

                @if($profile && $profile->logo)
                    <img
                        src="{{ Storage::url($profile->logo) }}"
                        alt="Logo"
                        class="h-10 w-10 rounded-full object-cover border border-gray-200"
                    >
                @else
                    <img
                        src="{{ asset('images/logo-desa.png') }}"
                        alt="Logo"
                        class="h-10 w-10 rounded-full object-cover border border-gray-200"
                    >
                @endif

                <div class="leading-tight">
                    <h1 class="text-sm md:text-base font-bold text-gray-800">
                        {{ $profile->village_name ?? 'Website Desa' }}
                    </h1>

                    <p class="text-[11px] text-gray-500">
                        Sistem Informasi Desa
                    </p>
                </div>
            </div>

            <!-- DESKTOP MENU -->
            <div class="hidden lg:flex items-center gap-1">

                <a href="{{ route('home') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                    {{ request()->routeIs('home') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Beranda
                </a>

                <a href="{{ route('profile') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                    {{ request()->routeIs('profile') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Profil Desa
                </a>

                <a href="{{ route('news') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                    {{ request()->routeIs('news*') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Berita
                </a>

                <!-- DROPDOWN -->
                <div class="relative" id="desktop-dropdown-container">

                    <button id="desktop-dropdown-button"
                        type="button"
                        class="px-4 py-2 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-100 transition flex items-center gap-2">

                        Informasi

                        <svg id="desktop-dropdown-icon"
                            class="w-4 h-4 transition-transform duration-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- DROPDOWN MENU -->
                    <div id="desktop-dropdown-menu"
                        class="hidden absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden z-50">

                        <div class="p-2">

                            <a href="{{ route('services') }}"
                                class="block px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-100 transition">
                                Layanan
                            </a>

                            <a href="{{ route('documents') }}"
                                class="block px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-100 transition">
                                Dokumen
                            </a>

                            <a href="{{ route('government-structures') }}"
                                class="block px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-100 transition">
                                Struktur Pemerintahan
                            </a>





                            <a href="{{ route('umkm') }}"
                                class="block px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-100 transition">
                                UMKM
                            </a>

                            <a href="{{ route('tourism') }}"
                                class="block px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-100 transition">
                                Wisata
                            </a>

                            <a href="{{ route('gallery') }}"
                                class="block px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-100 transition">
                                Galeri
                            </a>

                            <a href="{{ route('aspirations') }}"
                                class="block px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-100 transition">
                                Aspirasi
                            </a>

                        </div>
                    </div>
                </div>

                <a href="{{ route('contact') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                    {{ request()->routeIs('contact') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Kontak
                </a>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-2">

                <a href="/admin/login"
                    class="hidden sm:flex items-center bg-gray-900 hover:bg-black text-white text-sm font-medium px-5 py-2 rounded-xl transition-all duration-200">
                    Login
                </a>

                <!-- MOBILE BUTTON -->
                <button id="mobile-menu-button"
                    type="button"
                    class="lg:hidden p-2 rounded-xl text-gray-700 hover:bg-gray-100 transition">

                    <!-- OPEN -->
                    <svg id="menu-open-icon"
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>

                    <!-- CLOSE -->
                    <svg id="menu-close-icon"
                        class="h-6 w-6 hidden"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- MOBILE MENU -->
        <div id="mobile-menu"
            class="hidden lg:hidden border-t border-gray-100 py-4">

            <div class="space-y-1">

                <a href="{{ route('home') }}"
                    class="block px-4 py-3 rounded-xl text-sm font-medium
                    {{ request()->routeIs('home') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Beranda
                </a>

                <a href="{{ route('profile') }}"
                    class="block px-4 py-3 rounded-xl text-sm font-medium
                    {{ request()->routeIs('profile') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Profil Desa
                </a>

                <a href="{{ route('news') }}"
                    class="block px-4 py-3 rounded-xl text-sm font-medium
                    {{ request()->routeIs('news*') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Berita
                </a>

                <!-- MOBILE DROPDOWN -->
                <div>

                    <button id="mobile-dropdown-button"
                        type="button"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-100 transition">

                        Informasi

                        <svg id="mobile-dropdown-icon"
                            class="w-4 h-4 transition-transform duration-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- DROPDOWN CONTENT -->
                    <div id="mobile-dropdown-menu"
                        class="hidden mt-2 ml-4 pl-4 border-l-2 border-gray-100 space-y-1">

                        <a href="{{ route('services') }}"
                            class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                            Layanan
                        </a>

                        <a href="{{ route('documents') }}"
                            class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                            Dokumen
                        </a>

                        <a href="{{ route('government-structures') }}"
                            class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                            Struktur Pemerintahan
                        </a>





                        <a href="{{ route('umkm') }}"
                            class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                            UMKM
                        </a>

                        <a href="{{ route('tourism') }}"
                            class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                            Wisata
                        </a>

                        <a href="{{ route('gallery') }}"
                            class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                            Galeri
                        </a>

                        <a href="{{ route('aspirations') }}"
                            class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                            Aspirasi
                        </a>
                    </div>
                </div>

                <a href="{{ route('contact') }}"
                    class="block px-4 py-3 rounded-xl text-sm font-medium
                    {{ request()->routeIs('contact') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Kontak
                </a>

                <!-- LOGIN -->
                <div class="pt-4 mt-3 border-t border-gray-100">

                    <a href="/admin/login"
                        class="block text-center bg-gray-900 hover:bg-black text-white text-sm font-medium px-4 py-3 rounded-xl transition">
                        Login Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    .rotate-180 {
        transform: rotate(180deg);
    }
</style>

<script>
function initNavbar() {

    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    const menuOpenIcon = document.getElementById('menu-open-icon');
    const menuCloseIcon = document.getElementById('menu-close-icon');

    const mobileDropdownButton = document.getElementById('mobile-dropdown-button');
    const mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
    const mobileDropdownIcon = document.getElementById('mobile-dropdown-icon');

    const desktopDropdownButton = document.getElementById('desktop-dropdown-button');
    const desktopDropdownMenu = document.getElementById('desktop-dropdown-menu');
    const desktopDropdownIcon = document.getElementById('desktop-dropdown-icon');

    // RESET EVENT
    if (mobileMenuButton) mobileMenuButton.replaceWith(mobileMenuButton.cloneNode(true));
    if (mobileDropdownButton) mobileDropdownButton.replaceWith(mobileDropdownButton.cloneNode(true));
    if (desktopDropdownButton) desktopDropdownButton.replaceWith(desktopDropdownButton.cloneNode(true));

    // RE-SELECT
    const newMobileButton = document.getElementById('mobile-menu-button');
    const newMobileDropdown = document.getElementById('mobile-dropdown-button');
    const newDesktopDropdown = document.getElementById('desktop-dropdown-button');

    // MOBILE MENU
    if (newMobileButton && mobileMenu) {

        newMobileButton.addEventListener('click', function (e) {

            e.stopPropagation();

            mobileMenu.classList.toggle('hidden');

            menuOpenIcon.classList.toggle('hidden');
            menuCloseIcon.classList.toggle('hidden');
        });
    }

    // MOBILE DROPDOWN
    if (newMobileDropdown && mobileDropdownMenu) {

        newMobileDropdown.addEventListener('click', function (e) {

            e.stopPropagation();

            mobileDropdownMenu.classList.toggle('hidden');

            mobileDropdownIcon.classList.toggle('rotate-180');
        });
    }

    // DESKTOP DROPDOWN
    if (newDesktopDropdown && desktopDropdownMenu) {

        newDesktopDropdown.addEventListener('click', function (e) {

            e.stopPropagation();

            desktopDropdownMenu.classList.toggle('hidden');

            desktopDropdownIcon.classList.toggle('rotate-180');
        });
    }

    // CLOSE OUTSIDE
    document.addEventListener('click', function (e) {

        if (
            desktopDropdownMenu &&
            !desktopDropdownMenu.contains(e.target) &&
            !newDesktopDropdown.contains(e.target)
        ) {
            desktopDropdownMenu.classList.add('hidden');
            desktopDropdownIcon.classList.remove('rotate-180');
        }

        if (
            mobileMenu &&
            !mobileMenu.contains(e.target) &&
            !newMobileButton.contains(e.target)
        ) {
            mobileMenu.classList.add('hidden');

            menuOpenIcon.classList.remove('hidden');
            menuCloseIcon.classList.add('hidden');
        }
    });
}

// LOAD
document.addEventListener('DOMContentLoaded', initNavbar);

// LIVEWIRE SUPPORT
document.addEventListener('livewire:navigated', initNavbar);
</script>
