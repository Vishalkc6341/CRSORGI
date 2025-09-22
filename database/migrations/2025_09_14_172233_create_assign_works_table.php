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
        Schema::create('assign_works', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assign_by')->index();
            $table->unsignedBigInteger('assign_to')->index();
            $table->json('mobile_update_ids')->nullable();
            $table->json('email_update_ids')->nullable();
            $table->json('mobile_email_update_ids')->nullable();
            $table->json('manual_aadhar_ids')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('assign_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('assign_to')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assign_works');
    }
};
