@if($profile)
<div class="bg-blue-50 p-4 rounded-lg mb-6">
    <h3 class="font-semibold text-lg mb-2">Informasi Desa {{ $profile->village_name }}</h3>
    <p class="text-sm text-gray-600">{{ $profile->address }}</p>
    <p class="text-sm text-gray-600">Telp: {{ $profile->phone ?? '-' }} | Email: {{ $profile->email ?? '-' }}</p>
</div>
@endif
