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
        Schema::create('donadores', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table-> string('tipodonacion');
            $table-> string('nombred');
            $table-> string('emaildonador');
            $table-> string('telefonod');
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donadores');
    }
};
