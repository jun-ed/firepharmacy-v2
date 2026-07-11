<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $m_oCart)
    {
    }

    /** Cart page. */
    public function index()
    {
        return view('pages.cart', [
            'items'    => $this->m_oCart->Items(),
            'subtotal' => $this->m_oCart->Subtotal(),
            'requiresRx' => $this->m_oCart->RequiresPrescription(),
        ]);
    }

    /** Add a product to the cart. */
    public function add(Request $loRequest)
    {
        $laData = $loRequest->validate([
            'nProductID' => ['required', 'integer', 'exists:tbl_Products,id'],
            'nQuantity'  => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $this->m_oCart->AddItem((int) $laData['nProductID'], (int) ($laData['nQuantity'] ?? 1));

        return back()->with('status', 'Added to your cart.');
    }

    /** Update a line quantity. */
    public function update(Request $loRequest)
    {
        $laData = $loRequest->validate([
            'nProductID' => ['required', 'integer'],
            'nQuantity'  => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->m_oCart->UpdateItem((int) $laData['nProductID'], (int) $laData['nQuantity']);

        return back()->with('status', 'Cart updated.');
    }

    /** Remove a line. */
    public function remove(Request $loRequest)
    {
        $laData = $loRequest->validate(['nProductID' => ['required', 'integer']]);
        $this->m_oCart->RemoveItem((int) $laData['nProductID']);

        return back()->with('status', 'Item removed.');
    }
}
