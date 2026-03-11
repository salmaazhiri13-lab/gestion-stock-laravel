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
        Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->string('numero_ordre');
            $table->date('date_inscription');
            $table->string('designation_objet');
            $table->string('provenance_etNumFacture')->nullable();
            $table->integer('nombre_objet');
            $table->string('affectation')->nullable();
            $table->decimal('prix_unitaire',8,2)->nullable();
            $table->date('date_radiation')->nullable();
            $table->string('motif_radiation')->nullable();
            $table->string('numero_pv')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiels');
    }
};
