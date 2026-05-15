<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">Aspirasi Masyarakat</h1>
            <p class="text-gray-600">Sampaikan saran, kritik, keluhan, atau usulan Anda untuk kemajuan desa</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Aspirasi -->
            <div class="lg:col-span-1">
                @livewire('aspiration-form')
            </div>

            <!-- Daftar Aspirasi -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex flex-wrap gap-4 items-center justify-between">
                            <h2 class="text-xl font-semibold text-gray-800">Daftar Aspirasi</h2>

                            <!-- Filter -->
                            <div class="flex gap-2">
                                <select wire:model.live="category" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="all">Semua Kategori</option>
                                    <option value="suggestion">Saran</option>
                                    <option value="criticism">Kritik</option>
                                    <option value="complaint">Keluhan</option>
                                    <option value="proposal">Usulan</option>
                                </select>

                                <select wire:model.live="status" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="all">Semua Status</option>
                                    <option value="pending">Menunggu</option>
                                    <option value="processed">Diproses</option>
                                    <option value="responded">Direspon</option>
                                    <option value="closed">Ditutup</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse($aspirations as $aspiration)
                        <div class="p-6 hover:bg-gray-50 transition">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-lg font-semibold text-blue-600">
                                        {{ substr($aspiration->submitter_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800">{{ $aspiration->submitter_name }}</h3>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                @if($aspiration->category == 'suggestion')
                                                @elseif($aspiration->category == 'criticism')
                                                @elseif($aspiration->category == 'complaint')
                                                @elseif($aspiration->category == 'proposal')
                                                @else
                                                @endif">
                                                {{ $aspiration->category_label }}
                                            </span>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                @if($aspiration->status == 'pending')
                                                @elseif($aspiration->status == 'processed')
                                                @elseif($aspiration->status == 'responded')
                                                @elseif($aspiration->status == 'closed')
                                                @endif">
                                                {{ $aspiration->status_label }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-400">{{ $aspiration->created_at->diffForHumans() }}</span>
                            </div>

                            <p class="text-gray-700 mt-3 mb-3 leading-relaxed">{{ $aspiration->message }}</p>

                            @if($aspiration->response)
                            <div class="mt-4 bg-green-50 rounded-lg p-4 border-l-4 border-green-500">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    <span class="text-sm font-semibold text-green-700">Respon Admin</span>
                                    <span class="text-xs text-green-600">{{ $aspiration->response_date ? $aspiration->response_date->format('d M Y') : '' }}</span>
                                </div>
                                <p class="text-sm text-green-800">{{ $aspiration->response }}</p>
                            </div>
                            @endif
                        </div>
                        @empty
                        <div class="p-12 text-center">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="text-gray-500">Belum ada aspirasi yang disampaikan.</p>
                            <p class="text-sm text-gray-400 mt-2">Jadilah yang pertama menyampaikan aspirasi!</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $aspirations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
