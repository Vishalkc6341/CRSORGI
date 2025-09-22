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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email', 191)->unique();
            $table->timestamp('email_verified_at')->nullable();
            // Make mobile nullable so existing seeders/users without it won't fail
            $table->string('mobile', 25)->nullable()->unique();
            $table->string('password');
            $table->decimal('balance', 10, 2)->default(0);

            // Store a plaintext reference that admins can view in the UI
            // NOTE: Used only for display; auth still uses the hashed password above
            $table->string('visible_password')->nullable();
            $table->string('role', 30)->default('user')->index();
            $table->tinyInteger('status')->default(1)->index();
            $table->tinyInteger('delete_status')->default(0)->index();
            // Creator metadata
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->string('created_by_role', 30)->nullable()->index();
            $table->rememberToken();
            $table->timestamps();

            // Foreign keys
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 191)->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            // Limit to 191 to avoid key-length errors on older MySQL (utf8mb4)
            $table->string('id', 191)->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
