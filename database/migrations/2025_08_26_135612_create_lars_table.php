<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('lars', function (Blueprint $table) {
            $table->id();
            $table->string('User_id');
            $table->string('Name');
            $table->string('Country');
            $table->string('Gmail');
            $table->string('Phone');
            $table->string('Profile')->nullable();
            $table->string('Comment');

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('lars');
    }
};
