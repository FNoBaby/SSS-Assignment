<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Build extends Model
{
    use HasFactory;

    public function buildItems()
    {
        return $this->hasMany(BuildItem::class);
    }

    // Enable mass assignment
    protected $fillable = ['name'];
}
