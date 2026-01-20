<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * List categories (public)
     */
    public function index()
    {
        return response()->json(
            Category::where('is_active', true)->get()
        );
    }

    /**
     * Show single category
     */
    public function show(Category $category)
    {
        return response()->json($category);
    }

    /**
     * Store category (admin only)
     */
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Only admin can create categories'
            ], 403);
        }

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category = Category::create($data);

        return response()->json([
            'message'  => 'Category created successfully',
            'category' => $category,
        ], 201);
    }

    /**
     * Update category (admin only)
     */
    public function update(Request $request, Category $category)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Only admin can update categories'
            ], 403);
        }

        $data = $request->validate([
            'name'      => 'sometimes|string|max:255',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('image')) {
            // حذف الصورة القديمة (اختياري لكنه نظيف)
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return response()->json([
            'message'  => 'Category updated successfully',
            'category' => $category,
        ]);
    }

    /**
     * Delete category (admin only)
     */
    public function destroy(Request $request, Category $category)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Only admin can delete categories'
            ], 403);
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully',
        ]);
    }
}
