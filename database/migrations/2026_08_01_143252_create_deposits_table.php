<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {

            $table->id();

            // Utilisateur
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Montant
            $table->decimal('amount', 12, 2);

            // Moyen de paiement
            $table->enum('method', [
                'orange_money',
                'mtn_momo'
            ]);

            // Statut
            $table->enum('status', [
                'pending',
                'completed',
                'failed',
                'rejected'
            ])->default('pending');

            // Référence du paiement
            $table->string('reference')
                ->nullable();

            // Note de l'administrateur
            $table->text('admin_note')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
