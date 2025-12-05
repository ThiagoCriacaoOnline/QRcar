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
        if(!Schema::hasColumn('marcas', 'categoria')) {
            Schema::table('marcas', function(Blueprint $table) {
                $table->enum('categoria',['carros', 'motos', 'caminhoes'])->after('nome');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasColumn('marcas', 'categoria')) {
            Schema::dropColumns('marcas', 'categoria');
        }
    }
};
