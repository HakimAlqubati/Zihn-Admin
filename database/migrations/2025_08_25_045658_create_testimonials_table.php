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
        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('author_name');
            $t->string('author_title')->nullable();
            $t->unsignedTinyInteger('rating')->default(5);
            $t->text('content');
            $t->string('avatar')->nullable();
            $t->boolean('is_visible')->default(true)->index();
            $t->unsignedInteger('sort_order')->default(0)->index();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
