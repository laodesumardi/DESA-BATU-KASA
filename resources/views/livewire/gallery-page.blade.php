<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Galeri Foto & Video</h1>
        <p class="text-gray-600 mb-8">Dokumentasi kegiatan dan potensi desa</p>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-3 mb-8 border-b border-gray-200 pb-4">
            <button
                wire:click="$set('type', 'all')"
                class="px-5 py-2 rounded-lg transition-all duration-200 {{ $type == 'all' ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua
            </button>
            <button
                wire:click="$set('type', 'image')"
                class="px-5 py-2 rounded-lg transition-all duration-200 {{ $type == 'image' ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fas fa-image mr-2"></i> Foto
            </button>
            <button
                wire:click="$set('type', 'video')"
                class="px-5 py-2 rounded-lg transition-all duration-200 {{ $type == 'video' ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fas fa-video mr-2"></i> Video
            </button>
        </div>

        <!-- Gallery Grid -->
        @if($galleries->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($galleries as $gallery)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group">
                @if($gallery->type == 'image')
                    <div class="relative overflow-hidden h-64">
                        <img
                            src="{{ $gallery->file_url }}"
                            alt="{{ $gallery->title }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        >
                        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-30 transition-opacity duration-300"></div>
                    </div>
                @else
                    <div class="relative w-full h-64 bg-gray-900 flex items-center justify-center group cursor-pointer" onclick="showVideoModal('{{ $gallery->file_url }}', '{{ $gallery->title }}')">
                        @php
                            $isYouTube = strpos($gallery->file_url, 'youtube.com') !== false || strpos($gallery->file_url, 'youtu.be') !== false;
                        @endphp

                        @if($isYouTube)
                            @php
                                // Extract YouTube video ID
                                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $gallery->file_url, $matches)) {
                                    $youtubeId = $matches[1];
                                }
                            @endphp
                            <img src="https://img.youtube.com/vi/{{ $youtubeId }}/maxresdefault.jpg" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center shadow-lg">
                                    <i class="fas fa-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        @else
                            <video class="w-full h-full object-cover" poster="{{ asset('images/video-placeholder.jpg') }}">
                                <source src="{{ $gallery->file_url }}" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-16 h-16 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                                    <i class="fas fa-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="p-5">
                    <h3 class="font-semibold text-lg text-gray-800 mb-2 line-clamp-1">{{ $gallery->title }}</h3>
                    @if($gallery->description)
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $gallery->description }}</p>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500">
                            <i class="far fa-calendar-alt mr-1"></i> {{ $gallery->created_at->format('d M Y') }}
                        </span>
                        <span class="text-xs px-2 py-1 rounded-full {{ $gallery->type == 'image' ? 'bg-blue-100 text-blue-600' : 'bg-red-100 text-red-600' }}">
                            <i class="fas {{ $gallery->type == 'image' ? 'fa-image' : 'fa-video' }} mr-1"></i>
                            {{ $gallery->type == 'image' ? 'Foto' : 'Video' }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $galleries->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-16 bg-gray-50 rounded-xl">
            <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Konten Galeri</h3>
            <p class="text-gray-500">Belum ada foto atau video yang diunggah.</p>
        </div>
        @endif
    </div>

    <!-- Modal untuk Video -->
    @push('scripts')
    <script>
        function showVideoModal(videoUrl, title) {
            // Buat modal
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4';
            modal.onclick = function(e) {
                if (e.target === modal) {
                    modal.remove();
                }
            };

            // Cek apakah YouTube
            const isYouTube = videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be');

            let videoHtml = '';
            if (isYouTube) {
                // Extract YouTube ID
                let videoId = '';
                if (videoUrl.includes('youtube.com/watch?v=')) {
                    videoId = videoUrl.split('v=')[1].split('&')[0];
                } else if (videoUrl.includes('youtu.be/')) {
                    videoId = videoUrl.split('youtu.be/')[1].split('?')[0];
                }
                videoHtml = `<iframe class="w-full max-w-4xl aspect-video" src="https://www.youtube.com/embed/${videoId}?autoplay=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                videoHtml = `<video class="w-full max-w-4xl" controls autoplay><source src="${videoUrl}" type="video/mp4"></video>`;
            }

            modal.innerHTML = `
                <div class="relative w-full max-w-5xl">
                    <button onclick="this.closest('.fixed').remove()" class="absolute -top-12 right-0 text-white text-3xl hover:text-gray-300">&times;</button>
                    <div class="bg-black rounded-lg overflow-hidden">
                        ${videoHtml}
                    </div>
                    <div class="mt-4 text-white text-center">
                        <p class="text-lg font-semibold">${title}</p>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
        }
    </script>
    @endpush
</div>
