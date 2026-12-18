<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Design extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'name',
        'apparel_style_id',
        'apparel_color_id',
        'print_method_id',
        'quantity',
        'fabric',
        'text',
        'font',
        'fill',
        'size',
        'arch',
        'art_x',
        'art_y',
        'art_scale',
        'artwork_path',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'size' => 'integer',
            'arch' => 'integer',
            'art_x' => 'integer',
            'art_y' => 'integer',
            'art_scale' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function style(): BelongsTo
    {
        return $this->belongsTo(ApparelStyle::class, 'apparel_style_id');
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(ApparelColor::class, 'apparel_color_id');
    }

    public function printMethod(): BelongsTo
    {
        return $this->belongsTo(PrintMethod::class);
    }
}
