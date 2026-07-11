<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    /** Static content pages (about, privacy, terms, refund, shipping). */
    public function show(string $sPage)
    {
        $lsView = "pages.content.{$sPage}";
        abort_unless(View::exists($lsView), 404);

        return view($lsView);
    }
}
