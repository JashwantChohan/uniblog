<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Admin only: add, rename and delete categories.
 * The "admin" middleware on these routes keeps everyone else out (403).
 */
class CategoryController extends Controller
{
    // The "Manage Categories" page: the add form and the table
    public function index()
    {
        // withCount('posts') makes MySQL count each category's posts in the same query.
        // The result is available as $category->posts_count.
        $categories = Category::withCount('posts')->orderBy('name')->get();

        return view('admin.categories.index', ['categories' => $categories]);
    }

    // Save a new category
    public function store(Request $request)
    {
        $validated = $request->validate(
            ['name' => ['required', 'string', 'max:50', 'unique:categories,name']],
            [],
            ['name' => 'category name']   // friendlier name in error messages
        );

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category "' . $validated['name'] . '" was added.');
    }

    // Show the rename form
    public function edit(Category $category)
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    // Save the new name
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate(
            // ignore(): the name must be unique, EXCEPT for this category's own row
            ['name' => ['required', 'string', 'max:50', Rule::unique('categories')->ignore($category->id)]],
            [],
            ['name' => 'category name']
        );

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category renamed to "' . $category->name . '".');
    }

    // Delete a category, but only if no posts use it
    public function destroy(Category $category)
    {
        // Check first, so the admin sees a friendly message instead of a database error page.
        // exists() asks MySQL "is there at least one?", which is faster than counting.
        // (The posts table's restrictOnDelete() is still there as a safety net.)
        if ($category->posts()->exists()) {
            return back()->with('error', 'Only empty categories can be deleted. "' . $category->name . '" still has articles.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category "' . $category->name . '" was deleted.');
    }
}
