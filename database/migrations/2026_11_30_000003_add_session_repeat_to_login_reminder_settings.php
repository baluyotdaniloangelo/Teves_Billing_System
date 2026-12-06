<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teves_login_reminder_popup_settings', function (Blueprint $table) {
            $table->boolean('repeat_during_session')->default(true);
            $table->unsignedSmallInteger('repeat_interval_minutes')->default(10);
        });
    }

    public function down(): void
    {
        Schema::table('teves_login_reminder_popup_settings', function (Blueprint $table) {
            $table->dropColumn(['repeat_during_session', 'repeat_interval_minutes']);
        });
    }
};
