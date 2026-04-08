<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Video;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        Video::create([
            'title' => 'تعديل بيانات الحساب',
            'description' => 'خطوات تعديل بيانات حسابك بمنصة معلمي من خلال الموقع',
            'youtube_url' => 'https://www.youtube.com/watch?v=example1',
            'thumbnail' => null,
            'duration' => '00:51',
            'category' => 'تعليمي',
            'is_active' => true,
        ]);

        Video::create([
            'title' => 'تقارير الحصص السابقة',
            'description' => 'خطوات مشاهدة تقارير حصة سابقة بمنصة معلمي',
            'youtube_url' => 'https://www.youtube.com/watch?v=example2',
            'thumbnail' => null,
            'duration' => '00:34',
            'category' => 'تعليمي',
            'is_active' => true,
        ]);

        Video::create([
            'title' => 'حجز حصة مستعجلة',
            'description' => 'خطوات الاشتراك وحجز حصة مستعجلة بمنصة معلمي',
            'youtube_url' => 'https://www.youtube.com/watch?v=example3',
            'thumbnail' => null,
            'duration' => '01:20',
            'category' => 'تعليمي',
            'is_active' => true,
        ]);
    }
}
