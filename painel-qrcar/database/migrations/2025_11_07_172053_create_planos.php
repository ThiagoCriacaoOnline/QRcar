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
        Schema::create('planos', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); // Plano Básico PJ, Plano Premium PF, etc
            $table->enum('tipo', ['pf', 'pj']); // Pessoa Física ou Jurídica
            $table->string('descricao')->nullable();
            $table->decimal('preco', 10, 2);
            $table->integer('duracao_dias'); // 30, 180, 365
            $table->integer('limite_de_veiculos'); // Número máximo de veículos
            $table->decimal('preco_por_veiculo_extra', 8, 2)->default(0);
            $table->json('recursos')->nullable(); // Array de benefícios
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planos');
    }
};
