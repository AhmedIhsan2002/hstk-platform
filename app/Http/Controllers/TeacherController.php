<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.teacher-register');
    }

    public function register(Request $request)
    {
        // التحقق من صحة البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'experience' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // إنشاء حساب جديد
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'experience' => $request->experience,
            'password' => Hash::make($request->password),
            'user_type' => 'teacher', // نوع المستخدم: معلم
        ]);

        // تسجيل الدخول مباشرة بعد التسجيل
        Auth::login($user);

        // التوجيه إلى صفحة المعلم
        return redirect()->route('teacher.dashboard');
    }

    public function dashboard()
    {
        return view('teacher.dashboard');
    }
}
