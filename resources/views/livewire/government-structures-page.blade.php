<div class="max-w-7xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        Struktur Pemerintahan Desa
    </h1>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($structures as $item)

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <img
                    src="{{ Storage::url($item->photo) }}"
                    class="w-full h-64 object-cover"
                    alt="{{ $item->name }}"
                >

                <div class="p-5">

                    <h2 class="text-lg font-bold text-gray-800">
                        {{ $item->name }}
                    </h2>

                    <p class="text-sm text-gray-500 mb-2">
                        {{ $item->position }}
                    </p>

                    @if($item->nip)
                        <p class="text-sm text-gray-600">
                            NIP: {{ $item->nip }}
                        </p>
                    @endif

                    @if($item->duties)
                        <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                            {{ Str::limit($item->duties, 120) }}
                        </p>
                    @endif

                </div>
            </div>

        @empty

            <div class="col-span-full text-center py-10 text-gray-500">
                Data struktur pemerintahan belum tersedia.
            </div>

        @endforelse

    </div>
</div>
