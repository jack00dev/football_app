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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('sexe');
            $table->string('nationalite');
            $table->string('position')->isNotEmpty();
            $table->string('pied_fort')->isNotEmpty();
            $table->decimal('age')->default(value: 0);
            $table->decimal('numero_maillot')->default(value: 0);
            $table->float('taille')->default(value: 0);
            $table->float('poids')->default(value: 0);
            $table->float('vitesse')->default(value: 0);
            $table->string('photo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
