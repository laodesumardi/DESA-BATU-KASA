<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    protected $fillable = [
        // HERO
        'hero_image',
        'hero_title',
        'hero_subtitle',

        // DESA
        'village_name',
        'district',
        'regency',
        'province',
        'postal_code',

        // KONTAK
        'phone',
        'email',
        'website',

        // PROFIL
        'address',
        'history',
        'vision',
        'mission',

        // MEDIA
        'logo',

        // KEPALA DESA
        'village_head',
    ];
}
