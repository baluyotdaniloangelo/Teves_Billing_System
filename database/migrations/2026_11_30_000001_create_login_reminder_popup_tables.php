<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teves_login_reminder_popup_settings', function (Blueprint $table) {
            $table->bigIncrements('setting_id');
            $table->string('category', 40)->unique();
            $table->string('audience_mode', 12)->default('roles');
            $table->json('audience_values')->nullable();
            $table->enum('frequency', ['daily', 'weekly', 'monthly'])->default('weekly');
            $table->boolean('show_at_login')->default(true);
            $table->timestamps();
        });

        Schema::create('teves_login_reminder_popup_user_status', function (Blueprint $table) {
            $table->bigIncrements('status_id');
            $table->unsignedInteger('user_idx');
            $table->string('category', 40);
            $table->timestamp('last_shown_at')->nullable();
            $table->timestamps();
            $table->unique(['user_idx', 'category'], 'login_popup_user_category_unique');
            $table->index('last_shown_at');
        });

        $now = date('Y-m-d H:i:s');
        $defaultRoles = json_encode(['SUAdmin', 'Admin', 'Accounting_Staff']);
        DB::table('teves_login_reminder_popup_settings')->insert([
            [
                'category' => 'needs_billing',
                'audience_mode' => 'roles',
                'audience_values' => $defaultRoles,
                'frequency' => 'weekly',
                'show_at_login' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'post_dated_checks',
                'audience_mode' => 'roles',
                'audience_values' => $defaultRoles,
                'frequency' => 'weekly',
                'show_at_login' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('teves_login_reminder_popup_user_status');
        Schema::dropIfExists('teves_login_reminder_popup_settings');
    }
};
