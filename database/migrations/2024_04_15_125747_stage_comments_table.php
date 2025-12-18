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
        Schema::create('stage_comments', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->bigInteger('stage_id'); //
            $table->bigInteger('by_id'); //user who write comment
            $table->bigInteger('parent_id')->nullable(); //set as a replay or a new comment
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stage_comments');
    }
};
