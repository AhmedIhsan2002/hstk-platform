<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gift;
use Illuminate\Support\Facades\Auth;

class GiftController extends Controller
{
    public function store(Request $request)
    {
        // التحقق من صحة البيانات
        $request->validate([
            'recipient_name' => 'required|string',
            'recipient_phone' => 'required|string',
            'package_type' => 'required|string',
            'stage' => 'required|string',
            'subject' => 'required|string',
            'sessions_count' => 'required|in:2,8',
        ]);

        // حساب السعر
        $pricePerSession = ($request->sessions_count == 2) ? 64 : 56;
        $totalPrice = $request->sessions_count * $pricePerSession;

        // حفظ الهدية في قاعدة البيانات
        $gift = Gift::create([
            'recipient_name' => $request->recipient_name,
            'recipient_phone' => $request->recipient_phone,
            'package_type' => $request->package_type,
            'stage' => $request->stage,
            'subject' => $request->subject,
            'sessions_count' => $request->sessions_count,
            'price' => $totalPrice,
            'user_id' => Auth::id(), // المستخدم الحالي
            'is_used' => false,
        ]);

        // رسالة نجاح
        return redirect()->route('gifts')->with('success', 'تم إضافة الهدية بنجاح');
    }
}
