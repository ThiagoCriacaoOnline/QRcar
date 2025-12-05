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
        if(!Schema::hasColumn('veiculos', 'marca_id')) {
            Schema::table('veiculos', function(Blueprint $table) {
                $table->foreignId('marca_id')->after('modelo_id')->constrained('marcas', 'id')->cascadeOnDelete();
            });
        }
    }
    
    /**
     * Reverse the migrations.
    */
    public function down(): void
    {
        if(Schema::hasColumn('veiculos', 'marca_id')) {
            Schema::dropColumns('veiculos', 'marca_id');
        }
    }
};
