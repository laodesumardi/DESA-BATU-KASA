<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <nav class="text-sm text-gray-500 mb-4">
                    <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a> /
                    <a href="{{ route('news') }}" class="hover:text-blue-600">Berita</a> /
                    <span class="text-gray-700">{{ $article->title }}</span>
                </nav>

                <article class="bg-white rounded-lg shadow-md p-6">
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $article->title }}</h1>
                    <div class="flex items-center space-x-4 text-sm text-gray-500 mb-6 pb-4 border-b">
                        <span><i class="far fa-calendar-alt mr-1"></i> {{ $article->publish_date->format('d F Y') }}</span>
                        <span><i class="far fa-user mr-1"></i> {{ $article->author->name ?? 'Admin' }}</span>
                        <span><i class="far fa-eye mr-1"></i> {{ number_format($article->views) }} dilihat</span>
                    </div>
                    @if($article->thumbnail)
                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-full rounded-lg mb-6">
                    @endif
                    <div class="prose max-w-none">{!! $article->content !!}</div>
                </article>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Berita Terkait</h3>
                    <div class="space-y-4">
                        @forelse($relatedArticles as $related)
                        <div class="border-b pb-3 last:border-0">
                            <a href="{{ route('news.show', $related->slug) }}" class="hover:text-blue-600">
                                <h4 class="font-semibold line-clamp-2">{{ $related->title }}</h4>
                                <span class="text-xs text-gray-500">{{ $related->publish_date->format('d M Y') }}</span>
                            </a>
                        </div>
                        @empty
                        <p class="text-gray-500 text-sm">Tidak ada berita terkait.</p>
                        @endforelse
                    </div>
                </div>
                <a href="{{ route('news') }}" class="block bg-blue-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Berita
                </a>
            </div>
        </div>
    </div>
</div>
