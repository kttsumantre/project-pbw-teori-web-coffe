<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use GeneratesSlug;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // ---------- Relasi ----------

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ---------- Scope ----------

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): void
    {
        $query->when($term, fn (Builder $q) => $q->where('name', 'like', "%{$term}%"));
    }

    public function scopeInCategory(Builder $query, ?string $categorySlug): void
    {
        $query->when($categorySlug, fn (Builder $q) => $q->whereHas(
            'category',
            fn (Builder $category) => $category->where('slug', $categorySlug)
        ));
    }

    // ---------- Accessor & helper ----------

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? Storage::disk('public')->url($this->image)
            : 'https://placehold.co/600x600/44403c/fafaf9?text='.urlencode($this->name));
    }

    public function displayImageUrl(int $width = 800): string
    {
        if ($this->image) {
            return $this->image_url;
        }

        $name = strtolower($this->name);

        return match (true) {
            str_contains($name, 'cappuccino') => "https://images.unsplash.com/photo-1541167760496-1628856ab772?w={$width}&q=80",
            str_contains($name, 'espresso') => "https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w={$width}&q=80",
            str_contains($name, 'cold brew') => "https://images.unsplash.com/photo-1517701604599-bb29b565090c?w={$width}&q=80",
            str_contains($name, 'matcha') => "https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w={$width}&q=80",
            str_contains($name, 'coklat') => "https://images.unsplash.com/photo-1517578239113-b03992dcdd25?w={$width}&q=80",
            str_contains($name, 'croissant') => "https://images.unsplash.com/photo-1555507036-ab1f4038808a?w={$width}&q=80",
            str_contains($name, 'kentang') => "https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w={$width}&q=80",
            str_contains($name, 'tubruk') => "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w={$width}&q=80",
            str_contains($name, 'susu') => "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w={$width}&q=80",
            default => "https://images.unsplash.com/photo-1509042239860-f550ce710b93?w={$width}&q=80",
        };
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->stock > 0;
    }
}
