<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Run the migrations.
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->string('staff_id')->primary();
            $table->string('first_name');
            $table->string('middle_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone_number', 100)->unique();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->string('password')->nullable();
            $table->string('home_address')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('profile_pix')->default('default.jpg')->nullable(); 
            $table->unsignedBigInteger('title_id');
            $table->unsignedBigInteger('gender_id');            
            $table->unsignedBigInteger('status_id')->default(1);

            $table->foreign('status_id')->references('status_id') ->on('setup_statuses')->onDelete('restrict') ->onUpdate('cascade');
            $table->foreign('title_id')->references('title_id')->on('setup_titles')->onDelete('restrict') ->onUpdate('cascade');
            $table->foreign('gender_id')->references('gender_id')->on('setup_genders')->onDelete('restrict') ->onUpdate('cascade');
           
            $table->timestamps();
        });
    }

    //Reverse the migrations.
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
