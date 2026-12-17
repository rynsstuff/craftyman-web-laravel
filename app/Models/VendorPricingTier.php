<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorPricingTier extends Model
{
    protected $fillable = [
        'vendor_id', 'print_method_id', 'min_qty',
        'max_qty', 'unit_price', 'setup_fee', 'note',
    ];

    protected function casts(): array
    {
        return [
            'min_qty' => 'integer',
            'max_qty' => 'integer',
            'unit_price' => 'integer',
            'setup_fee' => 'integer',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function printMethod(): BelongsTo
    {
        return $this->belongsTo(PrintMethod::class);
    }
}