<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->when(request('category_id'), fn ($q) => $q->where('category_id', request('category_id')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'filters' => request()->only('category_id'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Products/Create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function edit(Product $product)
    {
        $product->load('category');

        return Inertia::render('Admin/Products/Edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
