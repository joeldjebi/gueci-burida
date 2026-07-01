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
        Schema::table('buridas', function (Blueprint $table) {
            // Changer le type de la colonne nom de int à varchar
            $table->string('nom')->change();

            // Changer le type de la colonne prenoms de int à varchar
            $table->string('prenoms')->change();

            // Ajouter les colonnes manquantes pour l'authentification
            $table->string('password')->nullable()->after('mobile');
            $table->timestamp('email_verified_at')->nullable()->after('password');
            $table->rememberToken()->after('email_verified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buridas', function (Blueprint $table) {
            // Revenir aux types originaux
            $table->integer('nom')->change();
            $table->integer('prenoms')->change();

            // Supprimer les colonnes ajoutées
            $table->dropColumn(['password', 'email_verified_at', 'remember_token']);
        });
    }
};
