@extends('admin.layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-gray-500 mb-2">الطلبات</h3>
        <p class="text-3xl font-black">{{ \App\Models\Order::count() }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-gray-500 mb-2">المستخدمين</h3>
        <p class="text-3xl font-black">{{ \App\Models\User::count() }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-gray-500 mb-2">الباقات</h3>
        <p class="text-3xl font-black">{{ \App\Models\Course::count() }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-gray-500 mb-2">الطلبات المعلقة</h3>
        <p class="text-3xl font-black">{{ \App\Models\Order::where('status', 'pending')->count() }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm p-6">
    <h2 class="text-xl font-bold mb-4">آخر الطلبات</h2>
    <table class="w-full">
        <thead class="border-b">
            <tr>
                <th class="text-right py-3">رقم الطلب</th>
                <th class="text-right">المستخدم</th>
                <th class="text-right">المبلغ</th>
                <th class="text-right">الحالة</th>
                <th class="text-right">الإجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\Order::latest()->take(5)->get() as $order)
            <tr class="border-b">
                <td class="py-3">{{ $order->order_number }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->total }} ريال</td>
                <td>
                    <span class="px-3 py-1 rounded-full text-xs
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                        @elseif($order->status == 'paid') bg-green-100 text-green-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ $order->status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.order.show', $order->id) }}" class="text-[#4D8076] hover:underline">عرض</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
