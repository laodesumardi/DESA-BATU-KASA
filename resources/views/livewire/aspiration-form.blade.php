<div>
    <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Kirim Aspirasi</h2>

        @if(session()->has('message'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
            {{ session('message') }}
        </div>
        @endif

        <form wire:submit.prevent="submit">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="submitter_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nama Anda">
                    @error('submitter_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon (Opsional)</label>
                    <input type="tel" wire:model="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 08123456789">
                    @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select wire:model="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Kategori</option>
                        <option value="suggestion">Saran</option>
                        <option value="criticism">Kritik</option>
                        <option value="complaint">Keluhan</option>
                        <option value="proposal">Usulan</option>
                    </select>
                    @error('category') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pesan <span class="text-red-500">*</span></label>
                    <textarea wire:model="message" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Tuliskan aspirasi Anda di sini..."></textarea>
                    <p class="text-xs text-gray-400 mt-1">Minimal 10 karakter, maksimal 1000 karakter</p>
                    @error('message') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Kirim Aspirasi
                </button>
            </div>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-200">
            <p class="text-xs text-gray-400 text-center">
                Aspirasi Anda akan kami tindak lanjuti.<br>
                Harap isi data dengan benar.
            </p>
        </div>
    </div>
</div>
