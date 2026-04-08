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
        Schema::create('gifts', function (Blueprint $table) {
           $table->id();
        $table->string('recipient_name');
        $table->string('recipient_phone');
        $table->string('package_type'); // specific, diverse
        $table->string('stage');
        $table->string('subject');
        $table->integer('sessions_count'); // 2 or 8
        $table->decimal('price', 8, 2);
        $table->foreignId('user_id')->constrained(); // الي اشترى الهدية
        $table->boolean('is_used')->default(false);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gifts');
    }
};
