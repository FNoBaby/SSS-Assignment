<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    use HasFactory;

    // Enable mass assignment
    protected $fillable = ['category_id', 'name', 'price_cents', 'socket'];
}
