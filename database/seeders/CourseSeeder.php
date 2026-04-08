<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Course::create([
        'title' => 'باقة الرياضيات',
        'subject' => 'رياضيات',
        'stage' => 'الابتدائي',
        'description' => 'معلم أو معلمة لمادة الرياضيات لجميع صفوف المرحلة الابتدائية',
        'image' => 'https://images.unsplash.com/photo-1509228468518-180dd482180c',
        'prices' => json_encode(['2' => 64, '8' => 56, 'urgent' => 76]),
        'features' => json_encode(['مدة الحصة 60 دقيقة', 'متابعة الدروس', 'مساعدة في حل الواجبات', 'التدريب على الاختبارات']),
    ]);

    \App\Models\Course::create([
        'title' => 'باقة القرآن الكريم',
        'subject' => 'القرآن',
        'stage' => 'الابتدائي',
        'description' => 'معلم أو معلمة لمادة القرآن الكريم لتصحيح التلاوة ومتابعة الحفظ والتجويد',
        'image' => 'https://images.unsplash.com/photo-1609599006353-e629aaabfeae',
        'prices' => json_encode(['2' => 64, '8' => 56, 'urgent' => 76]),
        'features' => json_encode(['مدة الحصة 60 دقيقة', 'تعليم النطق الصحيح', 'مراجعة دورية للحفظ']),
    ]);
      // أضف باقة جديدة هنا 👇
    \App\Models\Course::create([
        'title' => 'باقة العلوم',
        'subject' => 'علوم',
        'stage' => 'المتوسط',
        'description' => 'معلم أو معلمة لمادة العلوم لجميع صفوف المرحلة المتوسطة',
        'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d',
        'prices' => json_encode(['2' => 68, '8' => 60, 'urgent' => 80]),
        'features' => json_encode(['مدة الحصة 60 دقيقة', 'تجارب عملية', 'شرح مبسط', 'حل واجبات']),
    ]);
    }
}
