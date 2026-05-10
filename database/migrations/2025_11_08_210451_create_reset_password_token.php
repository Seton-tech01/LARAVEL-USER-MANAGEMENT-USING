<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Run the migrations.

    public function up(): void
    {
        Schema::create('reset_password_token', function (Blueprint $table) {
            $table->string('token', 100);
            $table->string('email', 255);
            $table->timestamp('created_at');
        });
    }

    // Reverse the migrations.
    public function down(): void
    {
        Schema::dropIfExists('reset_password_token');
    }
};
