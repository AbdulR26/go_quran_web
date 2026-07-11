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
        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type'); // prayer, supplication, wudhu, tayamum, mandi_wajib, haji, umrah, dzikir
            $table->string('category'); // sunnah, wajib, harian, dll
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->text('benefits')->nullable();
            $table->text('dalil')->nullable();
            $table->string('source')->nullable();
            $table->integer('estimated_time')->nullable(); // in minutes
            $table->string('difficulty')->default('mudah'); // mudah, sedang, sulit
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('status')->default('draft'); // draft, published
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guides');
    }
};
