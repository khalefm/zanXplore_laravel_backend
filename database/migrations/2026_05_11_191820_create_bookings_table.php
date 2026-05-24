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
        
            $table->unsignedBigInteger('trip_id');
        
            $table->string('booking_code')->unique(); // 🔥 IMPORTANT (better than invoice_no)
        
            $table->date('booking_date');
        
            $table->integer('adults');
            $table->integer('children')->default(0);
        
            $table->string('customer_name');
            $table->string('phone');
            $table->string('email');
        
            $table->string('location')->nullable();
            $table->text('requests')->nullable();
        
            $table->decimal('total_price', 10, 2); // 🔥 better than double
        
            $table->string('status')->default('PENDING'); 
            // PENDING | CONFIRMED | CANCELLED
        
            $table->string('invoice_path')->nullable(); // 🔥 PDF file path
        
            $table->timestamps();
        
            // optional FK (recommended)
            // $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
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
