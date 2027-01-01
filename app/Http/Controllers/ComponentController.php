<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Component;
use Illuminate\Http\Request;

class ComponentController extends Controller
{
    // Return the catalogue view, filtered and sorted from the query string
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $category = $categories->firstWhere('slug', $request->query('category'));

        // Only accept known values, so user input never reaches the SQL column name
        $sort = $request->query('sort') === 'price' ? 'price' : 'name';
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        // Load the categories in the same step to avoid one query per row
        $components = Component::with('category')
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->orderBy($sort === 'price' ? 'price_cents' : 'name', $direction)
            ->get();

        return view('components.index', compact('components', 'categories', 'category', 'sort', 'direction'));
    }

    // Return the details of one component and the builds that use it
    public function show(Component $component)
    {
        $component->load('category', 'buildItems.build');
        return view('components.show', compact('component'));
    }
}
