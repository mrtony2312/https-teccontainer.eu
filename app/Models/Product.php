<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedContent;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasLocalizedContent, HasTranslations;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'sku',
        'on_sale',
        'prices',
        'images',
        'attributes',
        'featured_position',
    ];

    public array $translatable = [
        'name',
        'slug',
        'short_description',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'on_sale' => 'boolean',
            'prices' => 'array',
            'images' => 'array',
            'attributes' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * The product a URL slug points to. When several products share a slug
     * the lowest id owns it; the others are reached through "{slug}-{id}".
     */
    public static function findBySlug(string $slug): ?self
    {
        $ownerId = self::slugOwners()[$slug] ?? null;

        if ($ownerId !== null) {
            return self::query()->find($ownerId);
        }

        if (preg_match('/^(.+)-(\d+)$/', $slug, $matches) !== 1) {
            return null;
        }

        $product = self::query()->find((int) $matches[2]);

        $isShadowed = $product !== null
            && in_array($matches[1], $product->slugValues(), true)
            && (self::slugOwners()[$matches[1]] ?? null) !== $product->id;

        return $isShadowed ? $product : null;
    }

    /**
     * Slug used in this product's URL, unique across the catalog.
     */
    public function urlSlug(?string $locale = null): string
    {
        $slug = (string) $this->translatedValue('slug', $locale);
        $ownerId = self::slugOwners()[$slug] ?? $this->id;

        return $ownerId === $this->id ? $slug : $slug.'-'.$this->id;
    }

    /**
     * @return list<string>
     */
    private function slugValues(): array
    {
        return array_values(array_filter(array_map('strval', $this->getTranslations('slug')), 'filled'));
    }

    /**
     * Lowest product id for every slug, in any locale.
     *
     * @return array<string, int>
     */
    private static function slugOwners(): array
    {
        return once(function (): array {
            $owners = [];

            foreach (self::query()->orderBy('id')->get(['id', 'slug']) as $product) {
                foreach ($product->slugValues() as $slug) {
                    $owners[$slug] ??= $product->id;
                }
            }

            return $owners;
        });
    }

    /**
     * Products whose name and description were actually written in $locale.
     * Missing JSON keys and empty strings are both excluded.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeListedInLocale(Builder $query, string $locale): Builder
    {
        return $query
            ->where("name->{$locale}", '!=', '')
            ->where(function (Builder $query) use ($locale): void {
                $query->where("description->{$locale}", '!=', '')
                    ->orWhere("short_description->{$locale}", '!=', '');
            });
    }

    /**
     * Compatibility accessor: the catalog is single-category per product,
     * but the product card markup iterates a collection.
     *
     * @return Attribute<Collection<int, Category>, never>
     */
    protected function categories(): Attribute
    {
        return Attribute::get(fn (): Collection => $this->category
            ? collect([$this->category])
            : collect());
    }

    /**
     * @return Attribute<Collection<int, object{path: string}>, never>
     */
    protected function gallery(): Attribute
    {
        return Attribute::get(fn (): Collection => collect($this->images ?? [])
            ->filter(fn ($image) => filled($image['path'] ?? null) && is_file(public_path(ltrim($image['path'], '/'))))
            ->map(fn ($image) => (object) ['path' => $image['path']])
            ->values());
    }

    protected function coverImage(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->gallery->first()?->path);
    }

    protected function isInStock(): Attribute
    {
        return Attribute::get(fn (): bool => true);
    }

    protected function isPurchasable(): Attribute
    {
        return Attribute::get(fn (): bool => $this->price > 0);
    }

    protected function sourceId(): Attribute
    {
        return Attribute::get(fn (): int => $this->id);
    }

    protected function price(): Attribute
    {
        return Attribute::get(function (): float {
            $cents = $this->prices['sale_price'] ?? $this->prices['price'] ?? 0;

            return round(((float) $cents) / 100, 2);
        });
    }

    protected function regularPrice(): Attribute
    {
        return Attribute::get(function (): float {
            $cents = $this->prices['regular_price'] ?? $this->prices['price'] ?? 0;

            return round(((float) $cents) / 100, 2);
        });
    }
}
