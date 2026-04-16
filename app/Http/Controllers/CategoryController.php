<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    // GET /api/categories
    public function index()
    {
        // Returnerer alle kategorier som JSON
        return response()->json(Category::all());
    }

    // GET /api/categories/{id}
    public function show(string $id)
    {
        // Returnerer én kategori. Returnerer automatisk 404 hvis den ikke findes.
        return response()->json(Category::findOrFail($id));
    }

    // POST /api/categories
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::create($validatedData);
        return response()->json($category, 201);
    }

    // PUT /api/categories/{id}
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update($validatedData);
        return response()->json($category);
    }

    // DELETE /api/categories/{id}
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json(null, 204); // 204 No Content = sletning lykkedes
    }
}
