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
        Schema::create('videos', function (Blueprint $table) {
          $table->id();
        $table->string('title');
        $table->string('description');
        $table->string('youtube_url'); // رابط يوتيوب
        $table->string('thumbnail')->nullable();
        $table->string('duration'); // مدة الفيديو (مثال: "00:51")
        $table->string('category'); // تصنيف الفيديو
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
