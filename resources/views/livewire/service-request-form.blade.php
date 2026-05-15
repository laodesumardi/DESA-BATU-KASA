<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Layanan Desa
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- LIST -->
        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">

            @foreach($services as $service)

                <div class="bg-white border rounded-2xl p-5 shadow-sm hover:shadow-md">

                    <h2 class="font-bold text-lg mb-2">
                        {{ $service->name }}
                    </h2>

                    <p class="text-sm text-gray-600 mb-4">
                        {{ Str::limit($service->requirements, 80) }}
                    </p>

                    <button
                        wire:click="selectService({{ $service->id }})"
                        class="w-full bg-gray-900 text-white py-2 rounded-xl text-sm"
                    >
                        Lihat Detail
                    </button>

                </div>

            @endforeach

        </div>

        <!-- DETAIL PANEL (INLINE, BUKAN MODAL) -->
        <div class="bg-white border rounded-2xl p-6 shadow-sm h-fit sticky top-20">

            @if($selectedService)

                <h2 class="text-xl font-bold mb-4">
                    {{ $selectedService->name }}
                </h2>

                <div class="space-y-4 text-sm text-gray-700">

                    <div>
                        <p class="font-semibold">Persyaratan</p>
                        <p>{{ $selectedService->requirements }}</p>
                    </div>

                    <div>
                        <p class="font-semibold">Prosedur</p>
                        <p>{{ $selectedService->procedure }}</p>
                    </div>

                    <div class="pt-4 border-t">
                        <p class="text-xs text-gray-500">Biaya</p>
                        <p class="text-xl font-bold">
                            Rp {{ number_format($selectedService->fee, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Estimasi</p>
                        <p class="font-semibold">
                            {{ $selectedService->processing_days }} hari kerja
                        </p>
                    </div>

                </div>

                <button
                    wire:click="closeDetail"
                    class="mt-6 w-full border py-2 rounded-xl text-sm hover:bg-gray-50"
                >
                    Tutup Detail
                </button>

            @else

                <div class="text-center text-gray-400 py-10">
                    <i class="fas fa-hand-pointer text-4xl mb-3"></i>
                    <p>Pilih layanan untuk melihat detail</p>
                </div>

            @endif

        </div>

    </div>

</div>
