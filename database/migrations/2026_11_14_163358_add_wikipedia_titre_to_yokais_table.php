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
        Schema::table('yokais', function (Blueprint $table) {
            $table->string('wikipedia_titre')->nullable()->after('faiblesse');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('yokais', function (Blueprint $table) {
            $table->dropColumn('wikipedia_titre');
        });
    }
};
