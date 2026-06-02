<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all()->map(function($c) {
            return [
                'id' => (string) $c->id,
                'name' => $c->name,
                'icon' => $c->icon,
                'type' => $c->type
            ];
        });
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:10',
            'type' => 'required|string|in:expense,income'
        ]);

        $category = Category::create($validated);
        
        return response()->json([
            'id' => (string) $category->id,
            'name' => $category->name,
            'icon' => $category->icon,
            'type' => $category->type
        ], 201);
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(null, 204);
    }
}
