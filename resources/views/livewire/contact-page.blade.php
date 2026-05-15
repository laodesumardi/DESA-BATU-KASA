<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Hubungi Kami</h2>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3"><i class="fas fa-map-marker-alt text-blue-600 text-xl mt-1"></i><div><p class="font-semibold">Alamat Kantor Desa</p><p class="text-gray-600">{{ $profile->address ?? 'Alamat belum diisi' }}</p></div></div>
                    <div class="flex items-start space-x-3"><i class="fas fa-phone text-blue-600 text-xl mt-1"></i><div><p class="font-semibold">Telepon</p><p class="text-gray-600">{{ $profile->phone ?? '-' }}</p></div></div>
                    <div class="flex items-start space-x-3"><i class="fas fa-envelope text-blue-600 text-xl mt-1"></i><div><p class="font-semibold">Email</p><p class="text-gray-600">{{ $profile->email ?? '-' }}</p></div></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Kontak Darurat</h2>
                <div class="space-y-4">
                    @forelse($emergencyContacts as $contact)
                    <div class="flex items-center justify-between border-b pb-3 last:border-0">
                        <div><p class="font-semibold">{{ $contact->institution }}</p><p class="text-gray-600 text-sm">{{ $contact->address }}</p></div>
                        <a href="tel:{{ $contact->phone }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 transition"><i class="fas fa-phone mr-1"></i> {{ $contact->phone }}</a>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada kontak darurat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
