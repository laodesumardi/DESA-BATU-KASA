<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Profil Desa</h1>

            <div class="prose max-w-none">
                @if($profile)
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Informasi Desa</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600"><strong>Nama Desa:</strong> {{ $profile->village_name }}</p>
                            <p class="text-gray-600"><strong>Kepala Desa:</strong> {{ $profile->village_head ?? '-' }}</p>
                            <p class="text-gray-600"><strong>Kecamatan:</strong> {{ $profile->district }}</p>
                            <p class="text-gray-600"><strong>Kabupaten/Kota:</strong> {{ $profile->regency }}</p>
                            <p class="text-gray-600"><strong>Provinsi:</strong> {{ $profile->province }}</p>
                            <p class="text-gray-600"><strong>Kode Pos:</strong> {{ $profile->postal_code ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600"><strong>Telepon:</strong> {{ $profile->phone ?? '-' }}</p>
                            <p class="text-gray-600"><strong>Email:</strong> {{ $profile->email ?? '-' }}</p>
                            <p class="text-gray-600"><strong>Website:</strong> {{ $profile->website ?? '-' }}</p>
                            <p class="text-gray-600"><strong>Alamat:</strong> {{ $profile->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Visi</h2>
                    <div class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-lg">
                        {!! $profile->vision ?? '<p class="text-gray-500 italic">Belum diisi</p>' !!}
                    </div>
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Misi</h2>
                    <div class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-lg">
                        {!! $profile->mission ?? '<p class="text-gray-500 italic">Belum diisi</p>' !!}
                    </div>
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Sejarah Desa</h2>
                    <div class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-lg">
                        {!! $profile->history ?? '<p class="text-gray-500 italic">Belum diisi</p>' !!}
                    </div>
                </div>
                @else
                <div class="text-center py-12">
                    <p class="text-gray-500">Data profil desa belum tersedia. Silakan login ke admin untuk mengisi profil desa.</p>
                    <a href="/admin/login" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Login Admin
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
