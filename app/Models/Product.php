<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'club_id',
        'name',
        'slug',
        'sku',
        'season',
        'jersey_type',
        'version',
        'allow_custom_name',
        'description',
        'price',
        'discount_price',
        'image',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'allow_custom_name' => 'boolean',
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->discount_price !== null && (float) $this->discount_price > 0 && (float) $this->discount_price < (float) $this->price) {
            return (float) $this->discount_price;
        }

        return (float) $this->price;
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->discount_price !== null
            && (float) $this->discount_price > 0
            && (float) $this->discount_price < (float) $this->price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if (! $this->has_discount || (float) $this->price <= 0) {
            return 0;
        }

        return (int) round((((float) $this->price - (float) $this->discount_price) / (float) $this->price) * 100);
    }

    public function getTotalStockAttribute(): int
    {
        if ($this->relationLoaded('sizes')) {
            return (int) $this->sizes->sum('stock');
        }

        return (int) $this->sizes()->sum('stock');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/jersey-placeholder.svg');
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/' . $this->image);
    }

    public function getVersionLabelAttribute(): string
    {
        return $this->version === 'player_version' ? 'Player Version' : 'Fan Version';
    }

    public function getJerseyTypeLabelAttribute(): string
    {
        return match ($this->jersey_type) {
            'home' => 'Home',
            'away' => 'Away',
            'third' => 'Third',
            'retro' => 'Retro',
            'custom' => 'Custom',
            default => ucfirst($this->jersey_type),
        };
    }
}
