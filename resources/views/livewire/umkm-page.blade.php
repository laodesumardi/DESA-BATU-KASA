@php
    use Illuminate\Support\Facades\Storage;
@endphp

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900">
            Produk Unggulan
        </h2>

        <p class="text-gray-500 mt-1">
            Produk terbaik dari UMKM desa
        </p>
    </div>

    <!-- GRID PRODUK -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">

        @foreach($featuredProducts as $product)

            @php
                // =========================
                // WHATSAPP LINK
                // =========================
                $phone = $product->umkm?->phone;

                // bersihkan nomor
                $waNumber = $phone ? preg_replace('/[^0-9]/', '', $phone) : null;

                $waLink = $waNumber
                    ? "https://wa.me/{$waNumber}?text=" . urlencode(
                        "Halo, saya tertarik dengan produk: " . $product->name .
                        " (Harga: " . $product->formatted_price . ")"
                    )
                    : null;
            @endphp

            <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300 overflow-hidden">

                <!-- IMAGE -->
                <div class="relative overflow-hidden">

                    <div class="w-full h-52 bg-gray-100">

                        @if($product->image)

                            <img
                                src="{{ Storage::url($product->image) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                                alt="{{ $product->name }}"
                            >

                        @else

                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="fas fa-image text-4xl"></i>
                            </div>

                        @endif

                    </div>

                    <!-- BADGE STOCK -->
                    <div class="absolute top-3 left-3">

                        @if($product->stock > 10)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                Tersedia
                            </span>
                        @elseif($product->stock > 0)
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
                                Terbatas
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                Habis
                            </span>
                        @endif

                    </div>

                    <!-- HEART -->
                    <div class="absolute top-3 right-3">
                        <button class="w-8 h-8 bg-white/80 backdrop-blur rounded-full flex items-center justify-center hover:bg-white transition">
                            <i class="far fa-heart text-gray-600"></i>
                        </button>
                    </div>

                </div>

                <!-- CONTENT -->
                <div class="p-4">

                    <!-- NAME -->
                    <h3 class="font-semibold text-gray-800 text-sm line-clamp-2 group-hover:text-blue-600 transition">
                        {{ $product->name }}
                    </h3>

                    <!-- PRICE -->
                    <p class="text-lg font-bold text-gray-900 mt-1">
                        {{ $product->formatted_price }}
                    </p>

                    <!-- UMKM -->
                    <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                        <i class="fas fa-store text-gray-400"></i>
                        {{ $product->umkm?->business_name ?? 'UMKM Tidak Ditemukan' }}
                    </p>

                    <!-- BUTTON -->
                    <div class="mt-3 flex gap-2">

                        @if($waLink)
                            <a
                                href="{{ $waLink }}"
                                target="_blank"
                                class="flex-1 bg-green-500 text-white text-xs py-2 rounded-lg hover:bg-green-600 transition text-center"
                            >
                                Pesan
                            </a>
                        @else
                            <button
                                disabled
                                class="flex-1 bg-gray-300 text-gray-500 text-xs py-2 rounded-lg cursor-not-allowed"
                            >
                                Tidak Ada WA
                            </button>
                        @endif

                        <button class="px-3 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-shopping-cart text-sm"></i>
                        </button>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>
