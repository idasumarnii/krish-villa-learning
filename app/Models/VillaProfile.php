<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillaProfile extends Model
{
    protected $fillable = [
        'name',
        'description',
        'address',
        'phone',
        'whatsapp',
        'email',
        'instagram',
        'maps_url',
        'maps_embed_url',
        'check_in_time',
        'check_out_time',
        'bank_name',
        'bank_account_name',
        'bank_account_number',

        // About Us Information
        'about_title',
        'about_description',
        'about_image_id',
    ];

    // Villa Gallery Images
    public function images()
    {
        return $this->hasMany(VillaImage::class);
    }

    // About Us Selected Image
    public function aboutImage()
    {
        return $this->belongsTo(
            VillaImage::class,
            'about_image_id'
        );
    }
}
