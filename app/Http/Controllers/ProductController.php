<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    /** Product detail page (resolved by slug). */
    public function show(string $sSlug)
    {
        $loProduct = Product::active()->where('sSlug', $sSlug)->firstOrFail();
        $loProduct->load(['Category', 'Manufacturer', 'Images']);

        $loRelated = Product::active()->inStock()
            ->where('nCategoryID', $loProduct->nCategoryID)
            ->where('id', '!=', $loProduct->id)
            ->take(4)->get();

        return view('pages.product', [
            'product' => $loProduct,
            'related' => $loRelated,
        ]);
    }
}
