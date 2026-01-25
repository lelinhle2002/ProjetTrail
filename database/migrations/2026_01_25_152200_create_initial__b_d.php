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
        Schema::create('departement', function(Blueprint $table)
        {
            $table->id();
            $table->string('nom_departement');
            $table->integer('population');
            $table->string('code_insee', 5)->unique();
            $table->string('iso_3166_2', 10);
            $table->geography('coordinates', subtype: 'point', srid: 4326); 
            $table->decimal('superficie', 8, 2);
            $table->integer('arrondissement');
            $table->string('site_web')->nullable();
            $table->timestamps();
        });
        Schema::create('village', function(Blueprint $table)
        {
            $table->id();
            $table->string('nom');
            $table->text('description');

            $table->foreignId('montagne_id')
                  ->constrained('montagne')
                  ->cascadeOnDelete();
        });
        Schema::create('animal', function(Blueprint $table)
        {
            $table->id();
            $table->string('nom_animal');
            $table->text('descriptif');
        });
        Schema::create('agriculture', function(Blueprint $table)
        {
            $table->id();
            $table->string('nom_agriculture');
            $table->text('descriptif');
            $table->string('saison');

            $table->foreignId('village_id')
                  ->constrained()
                  ->cascadeOnDelete();
        });
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->string('nom_evenement');
            $table->text('descriptif');

            $table->foreignId('village_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();
        });
        Schema::create('montagne', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('descriptif');
            $table->integer('altitude');
            $table->string('roches');
            $table->geography('coordonnee', 'point', 4326);
            $table->decimal('densite_des_arbres', 8, 2);

            $table->foreignId('departement_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('village_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('montagne');
        Schema::dropIfExists('village');
        Schema::dropIfExists('animal');
        Schema::dropIfExists('agriculture');
        Schema::dropIfExists('evenements');
        Schema::dropIfExists('departement');
    }
};
