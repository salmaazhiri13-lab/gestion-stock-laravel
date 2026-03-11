<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('sortie_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materiel_id')->constrained()->onDelete('cascade');
            $table->integer('quantite');
            $table->string('demandeur');
            $table->date('date_sortie');
            $table->string('observation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sortie_stocks');
    }
};
