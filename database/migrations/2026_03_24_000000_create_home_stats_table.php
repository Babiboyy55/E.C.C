<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_stats', function (Blueprint $table) {
            $table->id();
            $table->string('stat1_value', 20)->nullable();
            $table->string('stat1_label', 50)->nullable();
            $table->string('stat2_value', 20)->nullable();
            $table->string('stat2_label', 50)->nullable();
            $table->string('stat3_value', 20)->nullable();
            $table->string('stat3_label', 50)->nullable();
            $table->string('stat4_value', 20)->nullable();
            $table->string('stat4_label', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_stats');
    }
};
