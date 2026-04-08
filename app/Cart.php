<?php

namespace App;

class Cart
{
    public static function count()
    {
        return session()->get('cart_count', 0);
    }
}
