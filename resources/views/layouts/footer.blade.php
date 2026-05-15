<footer class="bg-gray-900 text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">Website Desa</h3>
                <p class="text-gray-400 text-sm">Melayani masyarakat dengan transparan dan profesional.</p>
            </div>
            <div>
                <h4 class="text-lg font-semibold mb-4">Tautan Cepat</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-white transition">Profil Desa</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-white transition">Berita</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition">Layanan</a></li>
                    <li><a href="{{ route('umkm') }}" class="hover:text-white transition">UMKM</a></li>
                    <li><a href="{{ route('tourism') }}" class="hover:text-white transition">Wisata</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-white transition">Galeri</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><i class="fas fa-map-marker-alt mr-2"></i> Alamat Desa</li>
                    <li><i class="fas fa-phone mr-2"></i> (021) 1234567</li>
                    <li><i class="fas fa-envelope mr-2"></i> email@desa.com</li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-semibold mb-4">Media Sosial</h4>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition text-2xl"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition text-2xl"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition text-2xl"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
            &copy; {{ date('Y') }} Website Desa. All rights reserved.
        </div>
    </div>
</footer>
