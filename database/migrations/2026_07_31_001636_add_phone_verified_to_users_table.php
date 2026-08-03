<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Indique si le numéro de téléphone est vérifié
            $table->boolean('phone_verified')
                  ->default(false);

        });
    }


    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Suppression de la colonne en cas de rollback
            $table->dropColumn('phone_verified');

        });
    }
};
