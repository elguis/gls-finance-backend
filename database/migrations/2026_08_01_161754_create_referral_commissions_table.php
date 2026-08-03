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
        Schema::create('referral_commissions', function (Blueprint $table) {

            $table->id();


            // Le parrain qui reçoit la commission
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();


            // Le filleul concerné
            $table->foreignId('referred_user_id')
                ->constrained('users')
                ->cascadeOnDelete();


            // Type de commission
            $table->enum('type', [
                'deposit',
                'investment',
                'profit'
            ]);


            // Montant gagné
            $table->decimal(
                'amount',
                12,
                2
            );


            // Pourcentage appliqué
            $table->decimal(
                'percentage',
                5,
                2
            );


            $table->text('description')
                ->nullable();


            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
    }
};
