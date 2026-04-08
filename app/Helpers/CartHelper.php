<?php

namespace App\Helpers;

class CartHelper
{
    public static function add($item, $type, $details = [])
    {
        $cart = session()->get('cart', []);

        $id = $type . '_' . $item->id;

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $item->id,
                'type' => $type,
                'title' => $item->title ?? $item->recipient_name ?? '',
                'price' => $details['price'] ?? 0,
                'quantity' => 1,
                'details' => $details
            ];
        }

        session()->put('cart', $cart);
        return count($cart);
    }

    public static function get()
    {
        return session()->get('cart', []);
    }

    public static function total()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public static function count()
    {
        return count(session()->get('cart', []));
    }

    public static function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    public static function clear()
    {
        session()->forget('cart');
    }
}
