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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);

            // classification
            $table->enum('type', ['rent', 'sale']);
            $table->enum('property_type', ['apartment', 'villa', 'office', 'shop', 'land']);

            // details
            $table->integer('bedrooms_count')->nullable();
            $table->integer('bathrooms_count')->nullable();
            $table->decimal('area_size', 10, 2)->nullable();
            $table->integer('floor_number')->nullable();



            // payment
            $table->enum('payment_type', ['cash', 'installments'])->nullable();
            $table->integer('installment_years')->nullable();
            $table->decimal('down_payment', 12, 2)->nullable();

            // ownership
            $table->enum('owner_type', ['owner', 'agent', 'developer'])->nullable();

            // condition
            $table->enum('furnishing_status', ['furnished', 'semi_furnished', 'unfurnished'])->nullable();

            // location
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();

            // extras
            $table->json('features')->nullable();

            // status
            $table->enum('status', ['available', 'sold', 'rented'])->default('available');

            // relation
            $table->foreignId('agent_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
