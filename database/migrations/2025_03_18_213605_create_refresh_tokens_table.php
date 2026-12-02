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
        Schema::create('refresh_tokens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('token_hash', 64)->unique();
            $table->string('user_agent', 400);
            $table->ipAddress('ip_address');
            $table->timestamp('expiration_in', 0)->nullable();
            $table->enum('expiration_type', ['SHORT', 'LONG'])->default('SHORT');
            $table->softDeletes();
            $table->timestamps();
            $table->charset = 'utf8mb4';

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refresh_tokens');
    }
};
