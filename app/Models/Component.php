<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function buildItems()
    {
        return $this->hasMany(BuildItem::class);
    }

    // Enable mass assignment
    protected $fillable = ['category_id', 'name', 'price_cents', 'socket'];
}
