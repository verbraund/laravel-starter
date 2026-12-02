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
        Schema::create('user_request_statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('access_token_id')->index();
            $table->unsignedBigInteger('method')->index();
            $table->unsignedBigInteger('url')->index();
            $table->unsignedSmallInteger('response_status')->index();
            $table->decimal('duration', 3, 3)->index();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('refresh_token_id')->references('id')->on('refresh_tokens');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_request_statistics');
    }
};
