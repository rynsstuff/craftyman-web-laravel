<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApparelStyle extends Model
{
    protected $fillable = ['code', 'name', 'price', 'model', 'is_active'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function toBuilderArray(): array
    {
        return [
            'id' => $this->code,
            'name' => $this->name,
            'price' => $this->price,
            'model' => $this->model,
        ];
    }
}
