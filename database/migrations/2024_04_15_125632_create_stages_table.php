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
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ask_id');  
            $table->string('procedure_title',100);
            $table->string('job', 50);
            $table->unsignedBigInteger('assign_id')->nullable();
            $table->string('status', 8)->nullable();//going - replied (done) - rejected (done)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
