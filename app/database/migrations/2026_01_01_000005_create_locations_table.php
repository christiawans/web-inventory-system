<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('warehouse_name', 120);
            $table->string('rack_code', 50);
            $table->enum('zone_type', ['dry', 'chiller', 'freezer'])->default('dry');
            $table->decimal('capacity', 12, 2)->default(0);
            $table->decimal('current_usage', 12, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
