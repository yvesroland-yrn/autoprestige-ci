<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('brand');
            $table->string('model');
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('mileage')->default(0);
            $table->string('fuel');
            $table->string('transmission')->default('Automatique');
            $table->string('body_type')->default('SUV');
            $table->unsignedSmallInteger('power_hp')->nullable();
            $table->unsignedSmallInteger('range_km')->nullable();
            $table->unsignedTinyInteger('seats')->default(5);
            $table->string('color_name');
            $table->string('color_hex', 7)->default('#c0c0c0');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->json('features')->nullable();
            $table->boolean('featured')->default(false);
            $table->unsignedSmallInteger('stock')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
