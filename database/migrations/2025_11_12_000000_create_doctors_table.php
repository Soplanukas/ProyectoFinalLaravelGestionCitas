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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('specialty');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('available_hours')->default(json_encode([
                'monday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'tuesday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'wednesday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'thursday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'friday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'saturday' => ['is_available' => false, 'start' => '09:00', 'end' => '13:00'],
                'sunday' => ['is_available' => false, 'start' => null, 'end' => null],
            ]));
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
