<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Attachment extends Model
{
    protected $guarded = [];

    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value ? 'https://pmpiucxklxbjquomgvas.supabase.co/storage/v1/object/public/attachments/' . $value : null,
        );
    }
}
