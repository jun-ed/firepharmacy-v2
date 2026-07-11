<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /** The signed-in customer's orders. */
    public function orders()
    {
        $loOrders = Auth::user()->Orders()->with('Items')->latest()->paginate(10);

        return view('account.orders', ['orders' => $loOrders]);
    }

    /** The signed-in customer's uploaded prescriptions. */
    public function prescriptions()
    {
        $loPrescriptions = Auth::user()->Prescriptions()->latest()->paginate(10);

        return view('account.prescriptions', ['prescriptions' => $loPrescriptions]);
    }
}
