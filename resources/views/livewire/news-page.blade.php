<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Berita & Informasi</h1>

        <div class="bg-white rounded-lg shadow p-4 mb-8">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari berita..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <select wire:model.live="type" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Kategori</option>
                        <option value="news">Berita</option>
                        <option value="announcement">Pengumuman</option>
                        <option value="information">Informasi</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $article)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                @if($article->thumbnail)
                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                    <i class="fas fa-newspaper text-4xl text-gray-400"></i>
                </div>
                @endif
                <div class="p-6">
                    <span class="text-xs text-blue-600 font-semibold uppercase">{{ $article->type_label }}</span>
                    <h3 class="text-xl font-semibold mt-2 mb-3 line-clamp-2">{{ $article->title }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $article->excerpt }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 text-sm"><i class="far fa-calendar-alt mr-1"></i> {{ $article->publish_date->format('d M Y') }}</span>
                        <a href="{{ route('news.show', $article->slug) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Baca →</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <i class="fas fa-newspaper text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Belum ada berita yang tersedia.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    </div>
</div>
