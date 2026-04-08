<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CartHelper;
use App\Models\Course;
use App\Models\Gift;

class CartController extends Controller
{
    public function index()
    {
        $cart = CartHelper::get();
        $total = CartHelper::total();
        return view('pages.cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $itemId = $request->item_id;
        $type = $request->item_type;

        if($type == 'course') {
            $item = Course::find($itemId);
            $details = ['sessions' => $request->sessions];
        } elseif($type == 'gift') {
            $item = Gift::find($itemId);
            $details = ['recipient' => $item->recipient_name ?? ''];
        } else {
            return back()->with('error', 'نوع المنتج غير معروف');
        }

        if(!$item) {
            return back()->with('error', 'المنتج غير موجود');
        }

        $price = $request->price;
        CartHelper::add($item, $type, [
            'price' => $price,
            'details' => $details
        ]);

        return redirect()->route('cart')->with('success', 'تمت الإضافة إلى السلة');
    }

    public function remove($id)
    {
        CartHelper::remove($id);
        return back()->with('success', 'تم حذف المنتج من السلة');
    }

    public function clear()
    {
        CartHelper::clear();
        return back()->with('success', 'تم إفراغ السلة');
    }
}
