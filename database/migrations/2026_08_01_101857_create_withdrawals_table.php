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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            // Montant demandé
            $table->decimal('amount', 12, 2);
            // Statut de la demande
            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');
            // Référence paiement (Orange Money, MTN...)
            $table->string('reference')
                ->nullable();
            // Note admin
            $table->text('admin_note')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
