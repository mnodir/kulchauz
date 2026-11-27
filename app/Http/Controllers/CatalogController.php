<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id')->get()->map(fn ($c) => [
            'id'    => $c->id,
            'name'  => $c->name,
            'image' => $c->image ? asset('storage/' . $c->image) : '',
        ]);

        $products = Product::where('is_active', true)->latest()->get()->map(fn ($p) => [
            'id'          => $p->id,
            'cat'         => $p->category_id,
            'name'        => $p->name,
            'description' => $p->description ?? '',
            'price'       => (int) $p->price,
            'image'       => $p->image ? asset('storage/' . $p->image) : '',
            'label'       => $p->label ?? '',
        ]);

        return view('maxsulotlar', compact('categories', 'products'));
    }
}