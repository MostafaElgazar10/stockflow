<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'category_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Register product images collection
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('product-images')
            ->useDisk('public');
    }

    // Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Old product images (temporary)
    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Cart items
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // Order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Old polymorphic images (temporary)
    public function morphImages()
    {
        return $this->morphMany(MorphImage::class, 'imageable');
    }

    // Tags
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    // Product colors
    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(Color::class);
    }

    // Product sizes
    public function sizes(): BelongsToMany
    {
        return $this->belongsToMany(Size::class);
    }
}
