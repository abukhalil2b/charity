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

        Schema::create('cateprocedures', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100); // this like name of group   
            $table->boolean('active')->default(true); 
        });

        Schema::create('procedures', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('order')->default(1); //1-2-3-4-5
            $table->string('title'); // this like name of group   
            $table->string('cateprocedure_id', 50)->nullable();
            $table->unsignedBigInteger('assign_id')->nullable();
            $table->string('job', 50);
            $table->boolean('active')->default(true); // we can skip
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procedures');
        Schema::dropIfExists('cateprocedures');
    }
};
