<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            // Owner (users.id)
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('title', 255);
            $table->string('type', 100); // Apartment, House, Condo, etc.
            $table->string('address', 255);
            $table->string('city', 100);
            $table->decimal('rent_amount', 12, 2)->default(0);
            $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
            $table->text('description')->nullable();

            $table->timestamps();

            // helpful indexes
            $table->index(['user_id', 'status']);
            $table->index(['city']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};