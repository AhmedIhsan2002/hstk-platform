@extends('layouts.app')

@section('title', 'رفع إيصال الدفع - حصتك')

@section('content')
<div class="container mx-auto px-8 py-16">
    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-lg p-8">

        <h1 class="text-2xl font-black text-gray-800 mb-6 text-center">رفع إيصال الدفع</h1>

        <div class="bg-gray-50 p-6 rounded-xl mb-8">
            <p class="mb-2"><span class="font-bold">رقم الطلب:</span> {{ $order->order_number }}</p>
            <p class="mb-2"><span class="font-bold">المبلغ:</span> {{ $order->total }} ريال</p>
            <p class="mb-2"><span class="font-bold">طريقة الدفع:</span>
                @if($order->payment_method == 'vodafone_cash')
                    فودافون كاش
                @else
                    نقدي
                @endif
            </p>
        </div>

        @if($order->payment_method == 'vodafone_cash')
            <div class="bg-blue-50 border border-blue-200 text-blue-700 p-4 rounded-xl mb-8 text-center">
                <p class="font-bold mb-2">رقم فودافون كاش للدفع:</p>
                <p class="text-2xl font-black">01050807610</p>
                <p class="text-sm mt-2">(حول المبلغ على هذا الرقم)</p>
            </div>

            <form action="{{ route('order.upload', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-6">
                    <label class="block font-bold mb-2">صورة الإيصال</label>
                    <input type="file" name="receipt" accept="image/*" class="w-full p-3 border rounded-lg" required>
                    <p class="text-xs text-gray-500 mt-1">أقصى حجم 2 ميجابايت - jpeg, jpg, png</p>
                </div>

                <button type="submit" class="w-full bg-[#4D8076] text-white py-4 rounded-xl font-bold hover:bg-[#3d665e] transition">
                    رفع الإيصال
                </button>
            </form>
        @else
            <div class="text-center">
                <p class="text-gray-600 mb-4">طريقة الدفع المختارة هي "الدفع عند الاستلام".</p>
                <p class="text-gray-600">سيتم التواصل معك لتأكيد الطلب.</p>
                <a href="{{ route('home') }}" class="inline-block mt-6 bg-[#4D8076] text-white px-8 py-3 rounded-lg font-bold">
                    العودة للرئيسية
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
