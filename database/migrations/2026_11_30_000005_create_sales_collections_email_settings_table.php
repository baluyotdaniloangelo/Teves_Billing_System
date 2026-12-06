<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teves_sales_collections_email_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('setting_id')->primary();
            $table->string('audience_mode', 12)->default('roles');
            $table->json('audience_values')->nullable();
            $table->timestamps();
        });

        $now = date('Y-m-d H:i:s');
        DB::table('teves_sales_collections_email_settings')->insert([
            'setting_id' => 1,
            'audience_mode' => 'roles',
            'audience_values' => json_encode(['SUAdmin']),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('teves_sales_collections_email_settings');
    }
};
