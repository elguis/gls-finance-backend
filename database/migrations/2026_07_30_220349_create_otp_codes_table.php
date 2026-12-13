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
        Schema::create('otp_codes', function (Blueprint $table) {

            // Identifiant de l'OTP
            $table->id();

            // Utilisateur concerné par l'OTP
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Numéro utilisé pour recevoir le SMS
            $table->string('phone');

            // Code à 6 chiffres envoyé par SMS
            $table->string('code');

            // Date d'expiration du code
            $table->timestamp('expires_at');

            // Date de validation du code
            $table->timestamp('verified_at')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};
