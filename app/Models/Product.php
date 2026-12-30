<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $price
 * @property bool $is_active
 * @property int $stock
 * @property string|null $image_path
 */
#[Fillable([
    'category_id',
    'name',
    'slug',
    'description',
    'price',
    'stock',
    'image_path',
    'is_active',
    'is_featured',
    'sold_count',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    #[Scope]
    protected function catalog(Builder $query, array $filters = []): Builder
    {
        $query->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereHas('category', function (Builder $categoryQuery): void {
                $categoryQuery->where('is_active', true);
            })
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['category'] ?? null, function (Builder $query, string $slug): void {
                $query->whereHas('category', function (Builder $categoryQuery) use ($slug): void {
                    $categoryQuery->where('slug', $slug)
                        ->where('is_active', true);
                });
            })
            ->when(
                isset($filters['min_price']) && $filters['min_price'] !== '',
                fn (Builder $query): Builder => $query->where('price', '>=', $filters['min_price']),
            )
            ->when(
                isset($filters['max_price']) && $filters['max_price'] !== '',
                fn (Builder $query): Builder => $query->where('price', '<=', $filters['max_price']),
            );

        return match ($filters['sort'] ?? 'latest') {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            default => $query->latest()->orderByDesc('id'),
        };
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }
}
