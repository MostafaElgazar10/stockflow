<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MorphImage extends Model
{
    protected $fillable = [
        'image',
    ];

    public function imageable()
    {
        return $this->morphTo();
    }
}










