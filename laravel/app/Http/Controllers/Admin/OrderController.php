<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** The fulfilment states an order can move through. */
    public const STATUSES = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = in_array($status, self::STATUSES, true) ? $status : null;

        return view('admin.orders.index', [
            'orders' => Order::query()
                ->when($status, fn ($q) => $q->where('status', $status))
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString(),
            'status'     => $status,
            'statuses'   => self::STATUSES,
            'counts'     => Order::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'totalCount' => Order::count(),
            'revenue'    => (int) Order::whereNotIn('status', ['cancelled'])->sum('amount'),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:' . implode(',', self::STATUSES),
        ]);

        $order->update(['status' => $validated['status']]);

        // back() keeps the active status filter intact.
        return back()->with('admin_ok', 'Order ' . $order->order_reference . ' marked as ' . $validated['status'] . '.');
    }
}
