<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->string('model_3d', 500)->nullable()->after('image');
            $table->boolean('model_3d_exact')->default(false)->after('model_3d');
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn(['model_3d', 'model_3d_exact']);
        });
    }
};
