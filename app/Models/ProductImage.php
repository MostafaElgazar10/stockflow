<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'image',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // رابط الصورة الكاملة
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->image);
    }

    // رابط الصورة المصغرة (مع fallback للصور القديمة)
    public function getThumbUrlAttribute(): string
    {
        $thumb = 'products/thumbs/' . basename($this->image);

        return Storage::disk('public')->exists($thumb)
            ? asset('storage/' . $thumb)
            : $this->url;
    }
}