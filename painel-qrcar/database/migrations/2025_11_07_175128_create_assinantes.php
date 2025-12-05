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
        Schema::create('assinantes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->unique();
            $table->string('celular')->nullable();
            $table->enum('tipo', ['pf', 'pj']);
            $table->string('document')->nullable(); // CPF ou CNPJ
            $table->string('password');
            $table->foreignId('plano_id')->constrained()->onDelete('cascade');
            $table->date('inicio_inscricao');
            $table->date('fim_inscricao');
            $table->enum('status', ['ativo', 'inativo', 'suspenso', 'cancelado'])->default('ativo');
            $table->integer('veiculos_extras')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assinantes');
    }
};
