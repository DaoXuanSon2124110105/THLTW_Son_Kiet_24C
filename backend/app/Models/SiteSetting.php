<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'site_name',
    'tagline',
    'logo',
    'favicon',
    'email',
    'phone',
    'hotline',
    'address',
    'working_hours',
    'facebook_url',
    'instagram_url',
    'youtube_url',
    'tiktok_url',
    'zalo_url',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'footer_text',
    'updated_by',
])]
class SiteSetting extends Model
{
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
