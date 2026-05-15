<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run()
    {
        Gallery::create([
            'title' => 'Kegiatan Gotong Royong',
            'file_path' => 'galleries/gotong-royong.jpg',
            'type' => 'image',
            'description' => 'Warga sedang melakukan gotong royong membersihkan lingkungan desa.',
        ]);

        Gallery::create([
            'title' => 'Peringatan HUT RI',
            'file_path' => 'galleries/hut-ri.jpg',
            'type' => 'image',
            'description' => 'Acara peringatan kemerdekaan RI ke-78.',
        ]);

        Gallery::create([
            'title' => 'Video Profil Desa',
            'file_path' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'type' => 'video',
            'description' => 'Video profil singkat desa kami.',
        ]);
    }
}
