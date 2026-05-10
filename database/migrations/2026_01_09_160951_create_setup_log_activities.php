<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Run the migrations.
    public function up(): void
    {
        Schema::create('setup_log_activities', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->text('description');
            $table->string('performed_by');
            $table->string('user_type');
            $table->string('ip_address');
            $table->string('device_model');
            $table->string('browser_name');
            $table->timestamps();
        });
    }

    //Reverse the migrations.
    public function down(): void
    {
        Schema::dropIfExists('setup_log_activities');
    }
};
