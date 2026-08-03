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
        Schema::create('investments', function (Blueprint $table) {

            $table->id();

            // Utilisateur qui investit
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Plan choisi
            $table->foreignId('plan_id')
                ->constrained()
                ->cascadeOnDelete();

            // Montant investi
            $table->decimal('amount', 12, 2);

            // Gain journalier calculé
            $table->decimal('daily_gain', 12, 2)
                ->default(0);

            // Gain total prévu
            $table->decimal('total_gain', 12, 2)
                ->default(0);

            // Gain déjà reçu
            $table->decimal('earned', 12, 2)
                ->default(0);

            // Dates
            $table->date('start_date');
            $table->date('end_date');

            // Statut de l'investissement
            $table->enum('status', [
                'active',
                'completed',
                'cancelled'
            ])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
