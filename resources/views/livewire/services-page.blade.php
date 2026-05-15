<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            Layanan Administrasi
        </h1>

        <p class="text-gray-600 mb-8">
            Berikut adalah layanan yang tersedia di Desa kami. Pilih layanan yang Anda butuhkan.
        </p>

        <!-- GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($services as $service)

                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6">

                    <div class="text-blue-600 mb-4">
                        <i class="fas fa-file-alt text-4xl"></i>
                    </div>

                    <h3 class="text-xl font-semibold mb-2">
                        {{ $service->name }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-4">
                        {{ \Illuminate\Support\Str::limit($service->requirements, 100) }}
                    </p>

                    <div class="flex justify-between items-center">

                        <span class="text-gray-500 text-sm">
                            <i class="far fa-clock mr-1"></i>
                            {{ $service->processing_days }} hari kerja
                        </span>

                        <span class="text-blue-600 font-semibold">
                            Rp {{ number_format($service->fee, 0, ',', '.') }}
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

    </div>
</div>
