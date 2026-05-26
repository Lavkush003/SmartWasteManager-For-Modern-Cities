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
        Schema::create('waste_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained('waste_categories')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->string('location_address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->date('preferred_date');
            $table->string('preferred_time')->default('morning'); // morning, afternoon, evening
            $table->string('image_path')->nullable();
            $table->enum('status', [
                'pending',
                'assigned',
                'accepted',
                'in_progress',
                'collected',
                'completed',
                'cancelled'
            ])->default('pending');
            $table->decimal('estimated_weight', 8, 2)->nullable(); // in kg
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_requests');
    }
};
