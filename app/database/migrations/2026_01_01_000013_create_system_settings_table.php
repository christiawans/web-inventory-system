<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('org_name', 150);
            $table->text('org_address')->nullable();
            $table->string('org_phone', 30)->nullable();
            $table->string('org_email', 120)->nullable();
            $table->boolean('low_stock_alert_enabled')->default(true);
            $table->integer('expired_warning_days')->default(7);
            $table->integer('session_timeout_minutes')->default(120);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
