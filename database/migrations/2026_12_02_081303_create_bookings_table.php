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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_option_id')->constrained()->cascadeOnDelete();
            $table->enum('service_type', ['grooming', 'vet', 'hotel']);
            $table->string('owner_name');
            $table->string('phone');
            $table->string('pet_name');
            $table->enum('pet_type', ['Kucing', 'Anjing']);
            $table->date('booking_date');                 // untuk hotel = check-in
            $table->string('booking_time')->nullable();
            $table->date('check_out')->nullable();        // khusus hotel
            $table->decimal('weight', 5, 1)->nullable();  // khusus grooming
            $table->unsignedTinyInteger('pet_count')->default(1);
            $table->boolean('use_courier')->default(false);
            $table->string('address')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_price')->default(0);
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};