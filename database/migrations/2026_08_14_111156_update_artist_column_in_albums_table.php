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
            Schema::table('albums', function (Blueprint $table) {
                $table->dropColumn('artist'); // Apaga a coluna de texto q a gnt usava
                $table->foreignId('artist_id')->constrained('artists')->onDelete('cascade'); // Cria a chave estrangeira
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('albums', function (Blueprint $table) {
            //
        });
    }
};
