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
        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('excerpt')->nullable();
            $t->longText('content')->nullable();      // أو JSON مع translatable
            $t->string('cover_image')->nullable();
            $t->enum('status', ['draft', 'published'])->default('draft')->index();
            $t->timestamp('published_at')->nullable()->index();
            $t->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $t->string('seo_title')->nullable();
            $t->string('seo_desc', 320)->nullable();
            $t->json('meta')->nullable();
            $t->softDeletes();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
