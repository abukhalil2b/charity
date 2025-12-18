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
        Schema::create('asks', function (Blueprint $table) {
            $table->id();
            $table->string('title');//string
            $table->unsignedBigInteger('asker_id')->nullable(); //User who will get benifit of this request
            $table->unsignedBigInteger('masjed_id')->nullable(); //Masjed who will get benifit of this request
            $table->unsignedBigInteger('cateprocedure_id'); //cateprocedure
            $table->string('status', 8)->nullable(); //NULL - going - replied (done) - rejected (done)
            $table->text('note')->nullable(); //after done maybe need to wirte some note. money paid
            $table->timestamps();
        });

        Schema::create('ask_user_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ask_id'); 
            $table->unsignedBigInteger('stage_id'); 
            $table->unsignedBigInteger('user_id'); 
            $table->timestamp('seen_at')->nullable();
            $table->timestamp('done_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asks');
        Schema::dropIfExists('ask_user_permissions');
    }
};
