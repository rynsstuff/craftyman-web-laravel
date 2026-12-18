<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignFill extends Model
{
    protected $fillable = ['hex', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
