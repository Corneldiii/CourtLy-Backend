<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            $table->string('name');
            $table->enum('sport_type', ['futsal', 'badminton', 'basket', 'tenis']);
            $table->decimal('price_per_hour', 10, 2);
            $table->decimal('price_night', 10, 2)->nullable(); // harga malam (>=18.00)
            $table->string('surface')->nullable(); // rumput sintetis, vinyl, dll
            $table->boolean('is_indoor')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};