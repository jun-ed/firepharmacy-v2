<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    /** Storefront landing page. */
    public function index()
    {
        $loCategories = Category::active()->orderBy('nSortOrder')->take(8)->get();
        $loFeatured = Product::active()->inStock()->latest()->take(8)->get();
        $loOtc = Product::active()->inStock()->where('bRequiresPrescription', false)->take(4)->get();

        return view('pages.home', [
            'categories' => $loCategories,
            'featured'   => $loFeatured,
            'otc'        => $loOtc,
        ]);
    }
}
