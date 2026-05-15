<div>
    @php
        $profile = \App\Models\VillageProfile::first();
    @endphp

  <div class="relative h-[75vh] bg-cover bg-center"
     style="background-image: url('{{ $profile?->hero_image ? asset('storage/'.$profile->hero_image) : 'https://source.unsplash.com/1600x900/?village,indonesia' }}')">

    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-28 text-white">

        <span class="text-emerald-300 uppercase text-sm tracking-wider">
            {{ $profile?->village_name ?? 'Desa Digital' }}
        </span>

        <h1 class="text-4xl md:text-6xl font-bold mt-3">
            {{ $profile?->hero_title ?? ('Selamat Datang di ' . ($profile?->village_name ?? 'Website Desa')) }}
        </h1>

        <p class="mt-4 text-lg text-gray-200 max-w-2xl">
            {{ \Illuminate\Support\Str::limit(strip_tags($profile?->hero_subtitle ?? $profile?->vision ?? 'Desa modern dan transparan'), 120) }}
        </p>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('services') }}"
               class="bg-white text-black px-6 py-3 rounded-lg font-semibold">
                Lihat Layanan
            </a>

            <a href="{{ route('profile') }}"
               class="border border-white px-6 py-3 rounded-lg">
                Profil Desa
            </a>
        </div>

    </div>
</div>

    <!-- Statistik Desa (Opsional - Tambahkan jika ada data) -->
    @php
        $totalResidents = \App\Models\Resident::count();
        $totalNews = \App\Models\Article::published()->count();
        $totalUmkm = \App\Models\UMKM::active()->count();
    @endphp

    <div class="bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div class="p-4">
                    <div class="text-2xl md:text-3xl font-bold text-emerald-600">{{ number_format($totalResidents) }}</div>
                    <div class="text-sm text-slate-500 mt-1">Penduduk Terdaftar</div>
                </div>
                <div class="p-4">
                    <div class="text-2xl md:text-3xl font-bold text-emerald-600">{{ number_format($totalNews) }}</div>
                    <div class="text-sm text-slate-500 mt-1">Artikel & Berita</div>
                </div>
                <div class="p-4">
                    <div class="text-2xl md:text-3xl font-bold text-emerald-600">{{ number_format($totalUmkm) }}</div>
                    <div class="text-sm text-slate-500 mt-1">UMKM Aktif</div>
                </div>
                <div class="p-4">
                    <div class="text-2xl md:text-3xl font-bold text-emerald-600">{{ $upcomingEvents->count() }}</div>
                    <div class="text-sm text-slate-500 mt-1">Agenda Mendatang</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Berita Terbaru Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-800">Berita Terbaru</h2>
                <div class="w-12 h-0.5 bg-emerald-500 mt-2"></div>
            </div>
            <a href="{{ route('news') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700 transition flex items-center gap-1">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        @if($latestNews->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestNews as $news)
            <div class="group bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 hover:shadow-md transition-all duration-300">
                @if($news->thumbnail)
                <img src="{{ $news->thumbnail_url }}" alt="{{ $news->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-48 bg-slate-100 flex items-center justify-center">
                    <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path>
                    </svg>
                </div>
                @endif
                <div class="p-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-emerald-600 uppercase tracking-wide">{{ $news->type_label }}</span>
                        <span class="text-xs text-slate-400">{{ $news->publish_date->format('d M Y') }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-2 line-clamp-2 group-hover:text-emerald-700 transition">{{ $news->title }}</h3>
                    <p class="text-slate-500 text-sm mb-4 line-clamp-2">{{ $news->excerpt }}</p>
                    <a href="{{ route('news.show', $news->slug) }}" class="inline-flex items-center gap-1 text-sm font-medium text-emerald-600 hover:gap-2 transition-all">
                        Baca Selengkapnya
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 bg-slate-50 rounded-xl">
            <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path>
            </svg>
            <p class="text-slate-500">Belum ada berita terbaru.</p>
        </div>
        @endif
    </div>

    <!-- Pengumuman & Event Section -->
    <div class="bg-slate-50 py-16 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

                <!-- Pengumuman -->
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6m0 6a3 3 0 110-6m0 6v6m-4-6h4m-4-6h4M4 13h.01M4 7h.01M8 3h.01M4 19h.01"></path>
                        </svg>
                        <h2 class="text-xl md:text-2xl font-bold text-slate-800">Pengumuman</h2>
                    </div>

                    @if($latestAnnouncements->count() > 0)
                    <div class="space-y-3">
                        @foreach($latestAnnouncements as $announcement)
                        <div class="bg-white rounded-lg border border-slate-200 p-4 hover:border-slate-300 transition">
                            <div class="flex gap-3">
                                <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-slate-800">{{ $announcement->title }}</h3>
                                    <p class="text-slate-500 text-sm mt-1">{{ Str::limit($announcement->excerpt, 100) }}</p>
                                    <span class="text-xs text-slate-400 mt-2 inline-block">{{ $announcement->publish_date->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="bg-white rounded-lg border border-slate-200 p-8 text-center">
                        <p class="text-slate-500">Belum ada pengumuman.</p>
                    </div>
                    @endif
                </div>

                <!-- Event Mendatang -->
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h2 class="text-xl md:text-2xl font-bold text-slate-800">Agenda Mendatang</h2>
                    </div>

                    @if($upcomingEvents->count() > 0)
                    <div class="space-y-3">
                        @foreach($upcomingEvents as $event)
                        <div class="bg-white rounded-lg border border-slate-200 p-4 hover:border-slate-300 transition">
                            <div class="flex gap-4">
                                <div class="text-center ">
                                    <div class="bg-emerald-50 rounded-lg py-1.5 px-2">
                                        <div class="text-xl font-bold text-emerald-700 leading-tight">{{ $event->start_date->format('d') }}</div>
                                        <div class="text-xs text-emerald-600">{{ $event->start_date->format('M') }}</div>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-800">{{ $event->title }}</h3>
                                    <p class="text-slate-500 text-sm mt-0.5">{{ $event->location }}</p>
                                    <span class="text-xs text-slate-400 inline-block mt-1">{{ $event->start_date->format('H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="bg-white rounded-lg border border-slate-200 p-8 text-center">
                        <p class="text-slate-500">Belum ada agenda mendatang.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Kontak & Layanan Cepat -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class=" from-emerald-50 to-teal-50 rounded-2xl p-8 md:p-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mb-4">Butuh Bantuan?</h2>
                    <p class="text-slate-600 mb-6">Hubungi kami melalui kontak berikut atau kunjungi kantor desa.</p>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="text-slate-700">{{ $profile->phone ?? '(021) 1234567' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-slate-700">{{ $profile->email ?? 'desa@example.com' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-slate-700">{{ $profile->address ?? 'Alamat Desa' }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center gap-4">
                    <a href="{{ route('services') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition text-center">
                        Layanan Desa
                    </a>
                    <a href="{{ route('contact') }}" class="border border-emerald-600 text-emerald-600 px-6 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition text-center">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
