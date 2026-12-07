<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        $activeCategory = $request->filled('kategori')
            ? $categories->firstWhere('slug', $request->string('kategori')->toString())
            : null;

        $products = Product::query()
            ->with('category')
            ->when($activeCategory, fn ($query) => $query->where('category_id', $activeCategory->id))
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->trim()->toString();
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->orderByRaw('stock = 0 ASC')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'products' => $products,
            'totalProducts' => Product::count(),
        ]);
    }
}
