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
        Schema::create('specialist_schedules', function (Blueprint $t) {
             $t->id();
            $t->foreignId('specialist_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('weekday'); // 0=Sun .. 6=Sat
            $t->time('start_time');
            $t->time('end_time');
            $t->unsignedSmallInteger('slot_minutes')->default(30);
            $t->boolean('is_active')->default(true)->index();
            $t->timestamps();
            $t->unique(['specialist_id','weekday','start_time','end_time'], 'uniq_spec_week_time');
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('specialist_schedules');
    }
};
