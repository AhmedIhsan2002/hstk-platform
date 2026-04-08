@extends('layouts.app')

@section('title', 'إتمام الطلب - حصتك')

@section('content')
<div class="container mx-auto px-8 py-16">
    <h1 class="text-3xl font-black mb-8">إتمام الطلب</h1>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- نموذج إتمام الطلب -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm p-8">
                <h2 class="text-xl font-bold mb-6">تفاصيل الطلب</h2>

                <form action="{{ route('order.place') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-6">
                        <label class="block font-bold mb-2">طريقة الدفع</label>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="vodafone_cash" class="accent-[#4D8076]" checked>
                                <span>💳 فودافون كاش</span>
                            </label>
                            <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="cash" class="accent-[#4D8076]">
                                <span>💰 الدفع عند الاستلام (نقدي)</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-2">ملاحظات (اختياري)</label>
                        <textarea name="notes" rows="3" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-[#4D8076] outline-none" placeholder="أي ملاحظات تريد إضافتها..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-[#4D8076] text-white py-4 rounded-xl font-bold text-lg hover:bg-[#3d665e] transition shadow-lg">
                        تأكيد الطلب
                    </button>
                </form>
            </div>
        </div>

        <!-- ملخص السلة -->
        <div class="md:col-span-1">
            <div class="bg-gray-50 rounded-2xl p-6 sticky top-24">
                <h2 class="text-xl font-bold mb-4">ملخص الطلب</h2>

                @foreach($cart as $item)
                <div class="flex justify-between items-center py-3 border-b">
                    <div>
                        <p class="font-bold">{{ $item['title'] }}</p>
                        <p class="text-xs text-gray-500">{{ $item['type'] == 'course' ? 'باقة' : 'هدية' }}</p>
                    </div>
                    <span class="font-bold text-[#4D8076]">{{ $item['price'] * $item['quantity'] }} ريال</span>
                </div>
                @endforeach

                <div class="flex justify-between items-center pt-4 mt-2 border-t-2">
                    <span class="font-bold text-lg">الإجمالي</span>
                    <span class="font-black text-xl text-[#4D8076]">{{ $total }} ريال</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
