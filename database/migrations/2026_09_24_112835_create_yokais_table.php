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
        Schema::create('yokais', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('nom_japonais');
            $table->text('description');
            $table->integer('niveau_danger');
            $table->string('image_url')->nullable();
            //$table->foreignId('type_id')->constrained();
            //$table->foreignId('region_id')->constrained();
            $table->text('faiblesse')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yokais');
    }
};
