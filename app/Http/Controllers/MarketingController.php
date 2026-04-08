<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class MarketingController extends Controller
{
    public function register(Request $request)
    {
        // التحقق من صحة البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'experience' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required',
        ]);

        // إنشاء مستخدم جديد بنوع "marketer"
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'experience' => $request->experience,
            'password' => Hash::make($request->password),
            'user_type' => 'marketer', // نوع المستخدم: مسوق
        ]);

        // تسجيل الدخول مباشرة
        Auth::login($user);

        // توجيه المستخدم لصفحة المسوق
       return redirect()->route('home')->with('success', 'تم التسجيل بنجاح كمسوق');
    }
}
