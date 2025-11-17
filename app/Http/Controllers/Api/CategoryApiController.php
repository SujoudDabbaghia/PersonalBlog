<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;

class CategoryApiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'role:admin']);
    }

    // Show all categories
    public function index()
    {
        return self::success(Category::all());
    }


    // Create a new category
    public function store(CategoryRequest $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $cat = Category::create(['name' => $request->name]);

        return self::success($cat, 'Category created');
    }


    // Edit category
    public function update(CategoryRequest $request, Category $category)
    {
        $request->validate(['name' => 'required']);

        $category->update(['name' => $request->name]);

        return self::success($category, 'Category updated');
    }


    // Delete category
    public function destroy(Category $category)
    {
        $category->delete();

        return self::success(null, 'Category deleted');
    }
}

