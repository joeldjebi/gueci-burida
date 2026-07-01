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
        Schema::create('buridas', function (Blueprint $table) {
            $table->id();
            $table->integer('role')->comment('1: Admin, 2: Manager');
            $table->string('nom');
            $table->string('prenoms');
            $table->string('email', 200);
            $table->string('mobile', 20);
            $table->integer('statut')->default(1);
            $table->string('password')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('ville_id')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index(['email', 'mobile']);
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buridas');
    }
};
