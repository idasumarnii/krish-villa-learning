<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillaImage extends Model
{
    protected $fillable = [
        'villa_profile_id',
        'image_path',
        'caption',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function villaProfile()
    {
        return $this->belongsTo(VillaProfile::class);
    }
}
