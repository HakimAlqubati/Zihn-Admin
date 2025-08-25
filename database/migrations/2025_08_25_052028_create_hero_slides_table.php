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
         Schema::create('hero_slides', function (Blueprint $t) {
            $t->id();

            // حقول مترجمة
            $t->json('title');
            $t->json('desc');
            $t->json('button_label')->nullable();

            // خصائص العرض
            $t->string('icon_name')->nullable();     // مثال: 'lightbulb' | 'heart' | 'comments'
            $t->string('gradient_key')->nullable();  // مثال: 'yellow_pink_purple' لمطابقة CSS لديك
            $t->unsignedInteger('sort_order')->default(0)->index();
            $t->boolean('is_active')->default(true)->index();

            // اختياري: ربط زر/رابط
            $t->string('link_url')->nullable();
            $t->string('link_target', 16)->nullable(); // _self / _blank

            // نشر/إيقاف تلقائيًا بوقت
            $t->timestamp('starts_at')->nullable()->index();
            $t->timestamp('ends_at')->nullable()->index();

            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
