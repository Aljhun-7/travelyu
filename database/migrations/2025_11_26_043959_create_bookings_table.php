<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('common_rooms')->default(10);
            $table->integer('standard_rooms')->default(8);
            $table->integer('premium_rooms')->default(5);
            $table->integer('shuttles')->default(5);
            $table->timestamps();
        });

        Schema::create('tourist_spots', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // beach, natural, cultural
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('price');
            $table->json('spot_ids'); // IDs of tourist spots
            $table->boolean('is_main')->default(false);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->integer('num_people');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('booking_type'); // hotel or tourist spot
            $table->string('room_type');
            $table->unsignedBigInteger('package_id')->nullable();
            $table->string('payment_method');
            $table->string('payment_status')->default('pending');
            $table->integer('total_price');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('tourist_spots');
        Schema::dropIfExists('hotels');
    }
};
