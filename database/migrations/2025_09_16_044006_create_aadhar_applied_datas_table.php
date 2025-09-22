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
        Schema::create('aadhar_applied_datas', function (Blueprint $table) {
            // Primary key
            $table->bigInteger('id')->autoIncrement();
            
            // Basic user information
            $table->string('parent_name')->nullable();
            $table->string('full_name');
            $table->string('old_name')->nullable();
            $table->string('full_name_in_local')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('aadhaar_no', 12);
            $table->string('father_aadhar')->nullable();
            
            // Contact information
            $table->string('mobile_no', 20)->nullable();
            $table->string('email', 191)->nullable();
            $table->text('address')->nullable();
            
            // Application details
            $table->unsignedBigInteger('appliedby')->index();
            $table->integer('purpose_id')->nullable(); // 1 for mobile number update, 2 for email id update, 3 for both email and mobile update
            $table->integer('domestic_update_purpose_id')->nullable();
            $table->integer('parent_type_id')->nullable();
            
            // Biometric data
            $table->string('finger1');
            $table->string('finger2');
            $table->string('finger3');
            $table->string('finger4');
            $table->string('finger5');
            
            // Proof documents
            $table->string('document_name')->nullable(); // Proof of Identity
            $table->string('poi')->nullable(); // Proof of Identity
            $table->string('poa')->nullable(); // Proof of Address
            $table->string('pob')->nullable(); // Proof of Birth
            $table->string('poe')->nullable(); // Proof of Existence
            $table->string('photo')->nullable();
            
            // Data storage
            $table->text('new_data')->nullable();
            $table->text('old_data')->nullable();
            $table->string('local_language_id')->nullable();
            
            // Status and tracking
            $table->integer('status')->default('0');
            $table->string('reason')->nullable();
            $table->unsignedBigInteger('status_update_by')->nullable()->index();
            $table->timestamp('status_update_date')->nullable();
            
            // Transaction details
            $table->string('eid_no')->nullable();
            $table->string('invoice')->nullable();
            $table->string('sr_no')->nullable();
            $table->decimal('price', 10, 2)->default(0.00);
            
            // Timestamps
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('appliedby')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('status_update_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aadhar_applied_datas');
    }
};