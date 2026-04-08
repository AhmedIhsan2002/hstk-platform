@extends('layouts.app')

@section('title', 'تم الطلب بنجاح - حصتك')

@section('content')
<div class="container mx-auto px-8 py-16">
    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-lg p-12 text-center">

        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-5xl">✅</span>
        </div>

        <h1 class="text-3xl font-black text-gray-800 mb-4">تم استلام طلبك بنجاح!</h1>

        <p class="text-gray-500 mb-8">
            رقم الطلب: <span class="font-bold text-[#4D8076]">{{ $order->order_number }}</span>
        </p>

        <div class="bg-gray-50 rounded-xl p-6 mb-8 text-right">
            <h2 class="font-bold mb-4">تفاصيل الطلب:</h2>
            @foreach($order->items as $item)
            <div class="flex justify-between py-2 border-b">
                <span>{{ $item->item_type == 'course' ? 'باقة' : 'هدية' }}</span>
                <span>{{ $item->price * $item->quantity }} ريال</span>
            </div>
            @endforeach
            <div class="flex justify-between pt-4 font-bold">
                <span>الإجمالي</span>
                <span class="text-[#4D8076]">{{ $order->total }} ريال</span>
            </div>
        </div>

        <div class="space-y-3">
            <p class="text-sm text-gray-500">
                @if($order->payment_method == 'vodafone_cash')
                    ✅ سيتم التواصل معك لتحويل مبلغ فودافون كاش
                @else
                    ✅ سيتم التواصل معك لتأكيد الطلب
                @endif
            </p>

          @if($order->payment_method == 'vodafone_cash' && !$order->payment_receipt)
    <a href="{{ route('order.payment', $order->id) }}" class="inline-block bg-[#4D8076] text-white px-8 py-3 rounded-lg font-bold hover:bg-[#3d665e] transition">
        💳 رفع إيصال الدفع
    </a>
@else
    <a href="{{ route('home') }}" class="inline-block bg-[#4D8076] text-white px-8 py-3 rounded-lg font-bold hover:bg-[#3d665e] transition">
        العودة للرئيسية
    </a>
@endif
        </div>

    </div>
</div>
@endsection
