<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with(['customer','items.product'])->latest()->get();
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items'       => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'customer_id' => $data['customer_id'] ?? null,
                'total' => 0,
                'status'=> 'new'
            ]);

            $total = 0;
            foreach ($data['items'] as $it) {
                $product = Product::findOrFail($it['product_id']);
                $price   = $product->price;
                $qty     = $it['qty'];
                // kurangi stok (opsional)
                if ($product->stock < $qty) abort(422, 'Stock not enough');
                $product->decrement('stock', $qty);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price_at_order' => $price,
                ]);
                $total += $price * $qty;
            }
            $order->update(['total'=>$total]);

            return $order->load(['customer','items.product']);
        });
    }

    public function show(Order $order)
    {
        return $order->load(['customer','items.product']);
    }

    public function update(Request $r, Order $order)
    {
        $data = $r->validate([
            'status' => 'sometimes|in:new,paid,cancelled'
        ]);
        $order->update($data);
        return $order->load(['customer','items.product']);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(['deleted'=>true]);
    }
}
