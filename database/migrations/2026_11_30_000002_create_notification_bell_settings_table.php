<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teves_notification_bell_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('setting_id')->primary();
            $table->boolean('sound_enabled')->default(true);
            $table->unsignedSmallInteger('repeat_interval_minutes')->default(60);
            $table->timestamps();
        });

        DB::table('teves_notification_bell_settings')->insert([
            'setting_id' => 1,
            'sound_enabled' => true,
            'repeat_interval_minutes' => 60,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('teves_notification_bell_settings');
    }
};
