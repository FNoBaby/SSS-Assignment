<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildItem extends Model
{
    use HasFactory;

    public function build()
    {
        return $this->belongsTo(Build::class);
    }

    public function component()
    {
        return $this->belongsTo(Component::class);
    }

    // Enable mass assignment
    protected $fillable = ['build_id', 'component_id'];
}
