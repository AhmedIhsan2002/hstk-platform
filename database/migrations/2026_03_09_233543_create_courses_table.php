<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
        $table->string('title'); // عنوان الباقة (مثال: باقة الرياضيات)
        $table->string('subject'); // المادة (رياضيات، علوم، ...)
        $table->string('stage'); // المرحلة (ابتدائي، متوسط، ثانوي)
        $table->text('description'); // وصف الباقة
        $table->string('image')->nullable(); // صورة الباقة
        $table->json('prices'); // الأسعار (مثال: {"2":64, "8":56, "urgent":76})
        $table->json('features'); // المميزات (مصفوفة من النقاط)
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
