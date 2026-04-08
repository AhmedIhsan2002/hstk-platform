<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Helpers\CartHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = CartHelper::get();
        $total = CartHelper::total();

        if(empty($cart)) {
            return redirect()->route('cart')->with('error', 'السلة فارغة');
        }

        return view('pages.checkout', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:vodafone_cash,cash',
            'notes' => 'nullable|string',
        ]);

        $cart = CartHelper::get();
        $total = CartHelper::total();

        if(empty($cart)) {
            return back()->with('error', 'السلة فارغة');
        }

        DB::beginTransaction();

        try {
            // إنشاء رقم طلب فريد
            $orderNumber = 'ORD-' . strtoupper(Str::random(8));

            // إنشاء الطلب
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id(),
                'subtotal' => $total,
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            // إضافة عناصر الطلب
            foreach($cart as $item) {
                // تحديد الموديل المناسب
                if($item['type'] == 'course') {
                    $itemable = \App\Models\Course::find($item['id']);
                } elseif($item['type'] == 'gift') {
                    $itemable = \App\Models\Gift::find($item['id']);
                }

                if($itemable) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'itemable_id' => $itemable->id,
                        'itemable_type' => get_class($itemable),
                        'item_type' => $item['type'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'details' => json_encode($item['details']),
                    ]);
                }
            }

            // إفراغ السلة
            CartHelper::clear();

            DB::commit();

            return redirect()->route('order.success', $order->id)
                ->with('success', 'تم إنشاء الطلب بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function success($orderId)
    {
        $order = Order::with('items')->findOrFail($orderId);

        // تأكد أن الطلب يخص المستخدم الحالي
        if($order->user_id != auth()->id()) {
            abort(403);
        }

        return view('pages.order-success', compact('order'));
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->latest()
                       ->paginate(10);

        return view('pages.orders', compact('orders'));
    }

    public function show($orderId)
    {
        $order = Order::with('items')->where('user_id', auth()->id())
                      ->findOrFail($orderId);

        return view('pages.order-details', compact('order'));
    }

    public function paymentForm($orderId)
{
    $order = Order::where('user_id', auth()->id())->findOrFail($orderId);
    return view('pages.payment', compact('order'));
}

public function uploadReceipt(Request $request, $orderId)
{
    $order = Order::where('user_id', auth()->id())->findOrFail($orderId);

    $request->validate([
        'receipt' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('receipt')) {
        $path = $request->file('receipt')->store('receipts', 'public');
        $order->payment_receipt = $path;
        $order->payment_status = 'pending'; // في انتظار المراجعة
        $order->save();
    }

    return redirect()->route('order.success', $order->id)
        ->with('success', 'تم رفع الإيصال بنجاح. سيتم مراجعته من الإدارة.');
}
}
