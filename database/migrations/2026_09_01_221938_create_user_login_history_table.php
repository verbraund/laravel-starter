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
        Schema::create('user_login_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('ip_address', 45);
            $table->string('user_agent', 400)->nullable();
            $table->boolean('is_success');
            $table->enum('failure_reason', ['NONE', 'INCORRECT_PASSWORD', 'UNVERIFIED_EMAIL', 'DEACTIVATED_USER', 'OTHER'])->default('NONE');
            $table->timestamp('attempted_at');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_login_history');
    }
};
