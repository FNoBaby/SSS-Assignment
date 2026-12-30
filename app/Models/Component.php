<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    // Use the ID and name in URLs, for example 1-amd-ryzen-5-7600
    public function getRouteKey()
    {
        return $this->id . '-' . Str::slug($this->name);
    }

    // Find the component from the ID at the start of the URL
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', (int) $value)->first();
    }

    // Turn 18900 cents into €189.00
    public function getFormattedPriceAttribute()
    {
        return '€' . number_format($this->price_cents / 100, 2);
    }

    // Enable mass assignment
    protected $fillable = ['category_id', 'name', 'price_cents', 'socket'];
}
