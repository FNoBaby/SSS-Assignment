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

    // Return the details of one component and the builds that use it
    public function show(Component $component)
    {
        $component->load('category', 'buildItems.build');
        return view('components.show', compact('component'));
    }
}
