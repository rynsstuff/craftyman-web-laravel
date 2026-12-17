<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $fillable = [
        'name', 'slug', 'badge', 'city', 'rating', 'reviews_count',
        'core_tech', 'stocks', 'min_order', 'min_order_qty', 'turnaround',
        'turnaround_days', 'reason', 'unit_price', 'setup', 'shipping',
        'tagline', 'on_time', 'description', 'methods', 'fabrics',
        'fabric_note', 'throughput', 'lead_time', 'rush_note',
        'email', 'phone', 'address', 'website', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'float',
            'reviews_count' => 'integer',
            'min_order_qty' => 'integer',
            'turnaround_days' => 'integer',
            'unit_price' => 'integer',
            'methods' => 'array',
            'fabrics' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function pricingTiers(): HasMany
    {
        return $this->hasMany(VendorPricingTier::class)->orderBy('min_qty');
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(VendorPortfolio::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(VendorReview::class);
    }

    public function toCardArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'badge' => $this->badge,
            'city' => $this->city,
            'rating' => $this->rating,
            'reviews' => $this->reviews_count,
            'core_tech' => $this->core_tech,
            'stocks' => $this->stocks,
            'min_order' => $this->min_order,
            'turnaround' => $this->turnaround,
            'reason' => $this->reason,
            'unit_price' => $this->unit_price,
            'setup' => $this->setup,
            'shipping' => $this->shipping,
            'turnaround_days' => $this->turnaround_days,
        ];
    }

    public function toProfileArray(): array
    {
        return [
            'tagline' => $this->tagline,
            'on_time' => $this->on_time,
            'description' => $this->description,
            'methods' => $this->methods ?? [],
            'fabrics' => $this->fabrics ?? [],
            'fabric_note' => $this->fabric_note,
            'throughput' => $this->throughput,
            'lead_time' => $this->lead_time,
            'rush_note' => $this->rush_note,
            'gallery_count' => $this->reviews_count,
            'gallery' => $this->reviews->map(fn (VendorReview $review) => [
                'stars' => $review->stars,
                'quote' => $review->quote,
                'author' => $review->author_name,
            ])->all(),
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'website' => $this->website,
        ];
    }
}