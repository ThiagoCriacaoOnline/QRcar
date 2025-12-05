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
        Schema::create('ficha_tecnica_carros', function (Blueprint $table) {
            $table->id();
            $table->string('fonte')->nullable();
            $table->string('titulo');
            
            // Motorização
            $table->string('motorizacao')->nullable();
            $table->string('tipo_motor')->nullable();
            $table->string('valvulas')->nullable();
            $table->string('alimentacao')->nullable();
            $table->string('posicao_motor')->nullable();
            $table->string('combustivel')->nullable();
            $table->integer('potencia_cv')->nullable();
            $table->integer('cilindrada_cm3')->nullable();
            $table->decimal('torque_kgfm', 8, 2)->nullable();
            $table->string('direcao')->nullable();
            $table->string('tracao')->nullable();
            $table->string('transmissao')->nullable();
            
            // Desempenho
            $table->integer('velocidade_max_kmh')->nullable();
            $table->decimal('tempo_0_100_kmh_s', 8, 2)->nullable();
            $table->decimal('consumo_cidade_kml', 8, 2)->nullable();
            $table->decimal('consumo_estrada_kml', 8, 2)->nullable();
            
            // Suspensão, Freio e Roda
            $table->string('suspensao_dianteira')->nullable();
            $table->string('suspensao_traseira')->nullable();
            $table->string('freio_dianteiro')->nullable();
            $table->string('freio_traseiro')->nullable();
            $table->string('roda')->nullable();
            $table->string('pneu')->nullable();
            
            // Dimensões
            $table->integer('comprimento_mm')->nullable();
            $table->integer('entre_eixos_mm')->nullable();
            $table->integer('altura_mm')->nullable();
            $table->integer('largura_mm')->nullable();
            $table->integer('peso_bruto_kg')->nullable();
            $table->integer('volume_atras_banco_l')->nullable();
            $table->integer('volume_cacamba_l')->nullable();
            $table->integer('capacidade_tanque_l')->nullable();
            $table->integer('portas')->nullable();
            $table->integer('ocupantes')->nullable();
            
            // Outras informações
            $table->json('dados_brutos')->nullable(); // Para armazenar o array completo
            $table->string('foto_principal')->nullable();
            $table->string('url_fonte')->nullable();
            $table->string('id_fonte')->nullable(); // ID do veículo na fonte original
            
            $table->timestamps();
            
            // Índices
            $table->index('fonte');
            $table->index('titulo');
            $table->index('combustivel');
            $table->index('tracao');
            $table->index('transmissao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ficha_tecnica_carros');
    }
};