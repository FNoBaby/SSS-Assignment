<?php

namespace App\Http\Controllers;

use App\Models\Component;

class ComponentController extends Controller
{
    // Return the catalogue view
    public function index()
    {
        // Load the categories in the same step to avoid one query per row
        $components = Component::with('category')->orderBy('name')->get();
        return view('components.index', compact('components'));
    }
}
