<?php

namespace App\Http\Controllers;

use App\Models\{BusinessSetting, Order};
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function show(Order $order): View
    {
        $order->load(['user', 'items.menu', 'payment']);
        $this->authorize('printReceipt', $order);

        return view('struk.show', [
            'order' => $order,
            'setting' => BusinessSetting::current(),
        ]);
    }
}
