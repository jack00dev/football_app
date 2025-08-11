<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->onDelete('cascade');
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('player_id')->constrained('players')->onDelete('cascade');
            $table->foreignId('assist_player_id')->nullable()->constrained('players')->nullOnDelete();
            $table->unsignedTinyInteger('minute');
            $table->tinyInteger('half')->default(1);
            $table->boolean('extra_time')->default(false);
            $table->boolean('stoppage_time')->default(false);
            $table->enum('type', ['normal', 'penalty', 'own_goal', 'free_kick', 'header'])->default('normal');
            $table->string('video_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
