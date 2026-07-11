<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        if ($request->ajax()) {
            $categories = Category::withCount('articles')->orderBy('name');
            return DataTables::of($categories)
                ->addColumn('articles_count', function (Category $category) {
                    return '<span class="badge-count">' . $category->articles_count . '</span>';
                })
                ->addColumn('action', function (Category $category) {
                    $btn = '<div class="action-buttons" style="justify-content: center;">';
                    $btn .= '<button type="button" class="btn-edit-action" onclick="editCategory(' . $category->id . ', \'' . e($category->name) . '\', \'' . addslashes(e($category->description)) . '\')"><i class="bi bi-pencil"></i> Edit</button>';
                    $btn .= '<form action="' . route('categories.destroy', $category->id) . '" method="POST" style="margin: 0;">' .
                            csrf_field() . method_field('DELETE') .
                            '<button type="button" class="btn-delete-action btn-confirm-delete-category" data-name="' . e($category->name) . '"><i class="bi bi-trash"></i> Hapus</button>' .
                            '</form>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['articles_count', 'action'])
                ->make(true);
        }

        return view('categories.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Hanya Administrator yang dapat menambahkan kategori.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Hanya Administrator yang dapat mengedit kategori.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Hanya Administrator yang dapat menghapus kategori.');
        }

        if ($category->articles()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki artikel.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
