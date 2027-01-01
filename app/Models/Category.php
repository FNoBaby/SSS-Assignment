<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    public function components()
    {
        return $this->hasMany(Component::class);
    }

    // Name used in the filter URL, for example cpu
    public function getSlugAttribute()
    {
        return Str::slug($this->name);
    }

    // Enable mass assignment
    protected $fillable = ['name'];
}
