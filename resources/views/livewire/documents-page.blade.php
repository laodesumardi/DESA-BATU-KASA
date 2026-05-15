{{-- resources/views/livewire/documents.blade.php --}}

<div class="min-h-screen bg-gray-50">

    <!-- HEADER -->
    <section class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Dokumen Desa
                    </h1>

                    <p class="mt-2 text-gray-600">
                        Download dokumen resmi desa dengan mudah.
                    </p>
                </div>

                <!-- SEARCH -->
                <div class="w-full lg:w-96">
                    <input
                        type="text"
                        wire:model.live="search"
                        placeholder="Cari dokumen..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-gray-900 focus:ring-0"
                    >
                </div>

            </div>

        </div>
    </section>

    <!-- CONTENT -->
    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- FILTER -->
            <div class="flex flex-wrap gap-2 mb-8">

                <button
                    wire:click="$set('category', '')"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ $category == '' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-100' }}">
                    Semua
                </button>

                @foreach ($categories as $key => $label)
                    <button
                        wire:click="$set('category', '{{ $key }}')"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition
                        {{ $category == $key ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-100' }}">
                        {{ $label }}
                    </button>
                @endforeach

            </div>

            <!-- DOCUMENT LIST -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                @forelse ($documents as $document)

                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition">

                        <!-- CATEGORY -->
                        <div class="flex items-center justify-between mb-4">

                            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                {{ $document->category_label }}
                            </span>

                            <span class="text-xs text-gray-500">
                                {{ $document->file_extension }}
                            </span>

                        </div>

                        <!-- TITLE -->
                        <h2 class="text-lg font-semibold text-gray-900 line-clamp-2">
                            {{ $document->title }}
                        </h2>

                        <!-- DESCRIPTION -->
                        <p class="mt-3 text-sm text-gray-600 line-clamp-3">
                            {{ $document->description ?: 'Tidak ada deskripsi dokumen.' }}
                        </p>

                        <!-- INFO -->
                        <div class="mt-5 space-y-2 text-sm text-gray-500">

                            <div class="flex items-center justify-between">
                                <span>Tanggal</span>
                                <span>{{ $document->document_date?->format('d M Y') }}</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span>Ukuran</span>
                                <span>{{ $document->file_size }}</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span>Download</span>
                                <span>{{ $document->download_count }}x</span>
                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="mt-6">

                            <a
                                href="{{ route('documents.download', $document->id) }}"
                                class="inline-flex items-center justify-center w-full bg-gray-900 hover:bg-black text-white text-sm font-medium px-4 py-3 rounded-xl transition duration-200"
                            >
                                Download Dokumen
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full">

                        <div class="bg-white border border-gray-200 rounded-2xl p-10 text-center">

                            <h3 class="text-lg font-semibold text-gray-900">
                                Dokumen tidak ditemukan
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                Belum ada dokumen yang tersedia.
                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

            <!-- PAGINATION -->
            <div class="mt-10">
                {{ $documents->links() }}
            </div>

        </div>
    </section>

</div>
