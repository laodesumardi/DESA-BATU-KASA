<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Wisata Desa</h1>
        <p class="text-gray-600 mb-8">Tempat wisata menarik yang bisa Anda kunjungi</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($tourisms as $tourism)
            @php $images = $tourism->images_urls; @endphp
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if(!empty($images))<img src="{{ $images[0] }}" alt="{{ $tourism->name }}" class="w-full h-56 object-cover">@else<div class="w-full h-56 bg-gray-200 flex items-center justify-center"><i class="fas fa-mountain text-4xl text-gray-400"></i></div>@endif
                <div class="p-4">
                    <h3 class="font-semibold text-xl mb-2">{{ $tourism->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($tourism->description, 120) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> {{ $tourism->location }}</span>
                        <span class="text-blue-600 font-semibold">{{ $tourism->formatted_fee }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12"><i class="fas fa-tree text-6xl text-gray-300 mb-4"></i><p class="text-gray-500">Belum ada data wisata.</p></div>
            @endforelse
        </div>
    </div>
</div>
