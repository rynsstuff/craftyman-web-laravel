<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PrintMethod extends Model
{
    protected $fillable = ['code', 'name', 'adder', 'note', 'is_active'];

    protected function casts(): array
    {
        return [
            'adder' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function pricingTiers(): HasMany
    {
        return $this->hasMany(VendorPricingTier::class);
    }
}