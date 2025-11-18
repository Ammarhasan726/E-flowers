<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = ['name', 'image', 'is_active'];

    public function products()
    {
        return $this->hasMany(product::class, 'category_id');
    }
}
