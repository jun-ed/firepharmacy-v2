<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Manages the shopping cart, backed by tbl_Carts/tbl_CartItems. A cart belongs
 * to the logged-in user, or to an anonymous browser via a session cart token
 * which is merged into the user's cart on login.
 */
class CartService
{
    /** Resolve (or create) the active cart for the current visitor. */
    public function ResolveCart(): Cart
    {
        if (Auth::check()) {
            $loCart = Cart::firstOrCreate(['nUserID' => Auth::id()]);
            $this->MergeGuestCart($loCart);

            return $loCart;
        }

        return Cart::firstOrCreate(['sSessionID' => $this->GuestToken()]);
    }

    /** Add a product to the cart (increments quantity if already present). */
    public function AddItem(int $nProductID, int $nQuantity = 1): void
    {
        $loProduct = Product::active()->findOrFail($nProductID);
        $loCart = $this->ResolveCart();

        $loItem = CartItem::firstOrNew([
            'nCartID'    => $loCart->id,
            'nProductID' => $loProduct->id,
        ]);

        $lnQuantity = ($loItem->nQuantity ?? 0) + max(1, $nQuantity);
        $loItem->nQuantity = min($lnQuantity, max(1, $loProduct->nStockQuantity));
        $loItem->save();
    }

    /** Set the exact quantity for a product; zero or less removes it. */
    public function UpdateItem(int $nProductID, int $nQuantity): void
    {
        $loCart = $this->ResolveCart();

        if ($nQuantity <= 0) {
            $this->RemoveItem($nProductID);

            return;
        }

        $loItem = CartItem::where('nCartID', $loCart->id)->where('nProductID', $nProductID)->first();
        if ($loItem) {
            $lnStock = (int) ($loItem->Product?->nStockQuantity ?? $nQuantity);
            $loItem->nQuantity = min($nQuantity, max(1, $lnStock));
            $loItem->save();
        }
    }

    /** Remove a product from the cart. */
    public function RemoveItem(int $nProductID): void
    {
        $loCart = $this->ResolveCart();
        CartItem::where('nCartID', $loCart->id)->where('nProductID', $nProductID)->delete();
    }

    /** Empty the cart entirely. */
    public function Clear(): void
    {
        $loCart = $this->ResolveCart();
        $loCart->Items()->delete();
    }

    /** Cart items eager-loaded with their products. */
    public function Items()
    {
        return $this->ResolveCart()->Items()->with('Product')->get();
    }

    /** Total number of units in the cart (for the header badge). */
    public function Count(): int
    {
        return (int) $this->ResolveCart()->Items()->sum('nQuantity');
    }

    /** Sum of line totals at current selling prices. */
    public function Subtotal(): float
    {
        return (float) $this->Items()->sum(fn (CartItem $loItem) => $loItem->LineTotal());
    }

    /** True when any cart item requires a prescription. */
    public function RequiresPrescription(): bool
    {
        return $this->Items()->contains(fn (CartItem $loItem) => (bool) ($loItem->Product?->bRequiresPrescription));
    }

    /** Stable per-browser cart token for guests. */
    private function GuestToken(): string
    {
        if (! session()->has('cart_token')) {
            session()->put('cart_token', (string) Str::uuid());
        }

        return session()->get('cart_token');
    }

    /** Fold a guest's session cart into the user's cart after login. */
    private function MergeGuestCart(Cart $loUserCart): void
    {
        $lsToken = session()->get('cart_token');
        if (! $lsToken) {
            return;
        }

        $loGuestCart = Cart::where('sSessionID', $lsToken)->first();
        if (! $loGuestCart || $loGuestCart->id === $loUserCart->id) {
            return;
        }

        foreach ($loGuestCart->Items as $loItem) {
            $this->AddItemToCart($loUserCart, (int) $loItem->nProductID, (int) $loItem->nQuantity);
        }

        $loGuestCart->Items()->delete();
        $loGuestCart->delete();
        session()->forget('cart_token');
    }

    /** Internal: add/increment an item on a specific cart (used during merge). */
    private function AddItemToCart(Cart $loCart, int $nProductID, int $nQuantity): void
    {
        $loItem = CartItem::firstOrNew(['nCartID' => $loCart->id, 'nProductID' => $nProductID]);
        $loItem->nQuantity = ($loItem->nQuantity ?? 0) + $nQuantity;
        $loItem->save();
    }
}
