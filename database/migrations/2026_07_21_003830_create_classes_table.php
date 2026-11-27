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
        if (Schema::hasTable('classes')) {
            Schema::table('classes', function (Blueprint $table) {
                $table->foreign('cls_major_id')->references('id')->on('majors');
            });

            return;
        }

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->integer('cls_level');
            $table->foreignId('cls_major_id')->constrained('majors');
            $table->integer('cls_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
