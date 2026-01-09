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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('fingerprint')->unique();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('page')->nullable();
            $table->string('referrer')->nullable();
            $table->integer('time_on_page')->default(0); // en secondes
            $table->string('screen_size')->nullable();
            $table->string('language')->nullable();
            $table->boolean('is_bot')->default(false);
            $table->timestamp('first_visit_at');
            $table->timestamp('last_visit_at');
            $table->timestamps();

            // Index pour les requêtes fréquentes
            $table->index('fingerprint');
            $table->index('first_visit_at');
            $table->index(['is_bot', 'first_visit_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
