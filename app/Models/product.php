<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = ['name','slug','description','price','image','stock','category_id'];

    public function category()
    {
        return $this->belongsTo(category::class, 'category_id');
    }

    public function reviews()
    {
        return $this->hasMany(review::class, 'product_id');
    }
}
