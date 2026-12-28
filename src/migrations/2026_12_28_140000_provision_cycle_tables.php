<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('compteur_cycle_states')) {
            Schema::create('compteur_cycle_states', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('image')->default('');
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('compteur_cycle_configs')) {
            Schema::create('compteur_cycle_configs', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('sensor_id')->unique();
                $table->unsignedInteger('compteur_cycle_state_id')->nullable();
                $table->integer('nb_cycles')->default(0);
                $table->integer('temps_ouverture')->default(20000);
                $table->integer('interval_cyclage')->default(60000);
                $table->integer('nb_erreurs_max')->default(3);
                $table->string('commentaire');
                $table->timestamps();
                $table->foreign('sensor_id')->references('id')->on('sensors');
                $table->foreign('compteur_cycle_state_id')->references('id')->on('compteur_cycle_states');
            });
        }
        if (! Schema::hasTable('compteur_cycle_erreurs')) {
            Schema::create('compteur_cycle_erreurs', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('sensor_id');
                $table->text('erreur');
                $table->timestamps();
                $table->foreign('sensor_id')->references('id')->on('sensors');
            });
        }
    }

    public function down(): void
    {
        // Tables may predate this package. Preserve histories for both versions.
    }
};
