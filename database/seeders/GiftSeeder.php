<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gift;

class GiftSeeder extends Seeder
{
    public function run(): void
    {
        Gift::create([
            'recipient_name' => 'أحمد محمد',
            'recipient_phone' => '0555555555',
            'package_type' => 'specific',
            'stage' => 'الابتدائي',
            'subject' => 'رياضيات',
            'sessions_count' => 8,
            'price' => 448, // 8 × 56
            'user_id' => 1, // تأكد من وجود مستخدم بهذا ID
            'is_used' => false,
        ]);

        Gift::create([
            'recipient_name' => 'فاطمة علي',
            'recipient_phone' => '0566666666',
            'package_type' => 'diverse',
            'stage' => 'المتوسط',
            'subject' => 'علوم',
            'sessions_count' => 2,
            'price' => 128, // 2 × 64
            'user_id' => 1,
            'is_used' => false,
        ]);
    }
}
