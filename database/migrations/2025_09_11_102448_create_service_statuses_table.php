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
        Schema::create('service_statuses', function (Blueprint $table) {
            $table->bigInteger('id')->autoIncrement();
            $table->string('title');
            $table->string('slug', 191)->unique();
    
            // Alerts
            $table->text('alert')->nullable();
            $table->boolean('alert_status')->default(0);
            $table->text('hindi_alert')->nullable();   // Hindi alert message
    
            // Sliders
            $table->string('header_slider')->nullable(); // Header slider image
            $table->boolean('header_slider_status')->default(0);


            $table->string('slider')->nullable();
            $table->string('hindi_slider')->nullable();  // Hindi version slider
            $table->boolean('slider_status')->default(0);
            
            // Service
            $table->boolean('service_status')->default(1);
            
            // Pricing
            $table->decimal('present_amount', 10, 2)->default(0.00);
            $table->decimal('old_amount', 10, 2)->nullable();
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_statuses');
    }
};
