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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            // Nom du plan
            $table->string('name');

            // Montant minimum et maximum d'investissement
            $table->decimal('min_amount', 10, 2);
            $table->decimal('max_amount', 10, 2);

            // Durée en jours
            $table->integer('duration');

            // Gain journalier en pourcentage
            $table->decimal('daily_percentage', 5, 2);

            // Plan actif ou désactivé
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }
};
