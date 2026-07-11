<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /** Product listing with search, category and Rx/OTC filters. */
    public function index(Request $loRequest)
    {
        $lsQuery      = trim((string) $loRequest->query('q', ''));
        $lnCategoryID = $loRequest->integer('category') ?: null;
        $lsRx         = $loRequest->query('rx');            // '1', '0' or null
        $lsSort       = $loRequest->query('sort', 'popular');

        $loProducts = Product::active()
            ->when($lsQuery !== '', function ($loBuilder) use ($lsQuery) {
                $loBuilder->where(function ($loInner) use ($lsQuery) {
                    $loInner->where('sName', 'like', "%{$lsQuery}%")
                        ->orWhere('sComposition', 'like', "%{$lsQuery}%");
                });
            })
            ->when($lnCategoryID, fn ($loBuilder) => $loBuilder->where('nCategoryID', $lnCategoryID))
            ->when($lsRx === '1', fn ($loBuilder) => $loBuilder->where('bRequiresPrescription', true))
            ->when($lsRx === '0', fn ($loBuilder) => $loBuilder->where('bRequiresPrescription', false))
            ->when($lsSort === 'price_low', fn ($loBuilder) => $loBuilder->orderBy('dSellingPrice'))
            ->when($lsSort === 'price_high', fn ($loBuilder) => $loBuilder->orderByDesc('dSellingPrice'))
            ->when($lsSort === 'popular', fn ($loBuilder) => $loBuilder->orderBy('nSortOrder')->latest())
            ->paginate(12)
            ->withQueryString();

        return view('pages.catalog', [
            'products'   => $loProducts,
            'categories' => Category::active()->orderBy('nSortOrder')->get(),
            'filters'    => ['q' => $lsQuery, 'category' => $lnCategoryID, 'rx' => $lsRx, 'sort' => $lsSort],
        ]);
    }
}
