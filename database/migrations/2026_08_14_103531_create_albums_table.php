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
            Schema::create('albums', function (Blueprint $table) {
                $table->id();
                
                // Cola essas 4 linhas aqui man
                $table->string('title');
                $table->string('artist');
                $table->integer('release_year');
                $table->string('genre');

                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
