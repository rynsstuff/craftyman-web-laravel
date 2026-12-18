<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApparelColor extends Model
{
    protected $fillable = ['name', 'hex', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function toBuilderArray(): array
    {
        return [
            'hex' => $this->hex,
            'name' => $this->name,
        ];
    }
}
