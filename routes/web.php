<?php

use App\Livewire\AspirationsPage;
use Illuminate\Support\Facades\Route;

use App\Livewire\HomePage;
use App\Livewire\NewsPage;
use App\Livewire\NewsDetail;
use App\Livewire\ServicesPage;
use App\Livewire\ServiceRequestPage;
use App\Livewire\UmkmPage;
use App\Livewire\TourismPage;
use App\Livewire\ContactPage;
use App\Livewire\ProfilePage;
use App\Livewire\GalleryPage;
use App\Livewire\DocumentsPage;
use App\Http\Controllers\DocumentDownloadController;
use App\Livewire\GovernmentStructuresPage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class)->name('home');

Route::get('/profil-desa', ProfilePage::class)->name('profile');

Route::get('/berita', NewsPage::class)->name('news');

Route::get('/berita/{slug}', NewsDetail::class)
    ->name('news.show');

Route::get('/layanan', ServicesPage::class)
    ->name('services');

// Route::get('/layanan/{serviceId}/request', ServiceRequestPage::class)
//     ->name('service.request');

Route::get('/umkm', UmkmPage::class)
    ->name('umkm');

Route::get('/wisata', TourismPage::class)
    ->name('tourism');

Route::get('/galeri', GalleryPage::class)
    ->name('gallery');

Route::get('/kontak', ContactPage::class)
    ->name('contact');

Route::fallback(function () {
    abort(404);
});

Route::get('/aspirasi', AspirationsPage::class)->name('aspirations');

Route::get('/documents', DocumentsPage::class)
    ->name('documents');

Route::get('/documents/download/{id}', [DocumentDownloadController::class, 'download'])
    ->name('documents.download');

Route::get('/government-structures', GovernmentStructuresPage::class)
    ->name('government-structures');
