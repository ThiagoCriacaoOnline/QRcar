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
        Schema::create('ficha_tecnica_motos', function (Blueprint $table) {
            $table->id();
            $table->string('fonte')->nullable();
            $table->string('marca');
            $table->string('modelo');
            $table->string('ano');
            
            // Motor
            $table->string('tipoMotor')->nullable();
            $table->string('refrigeracao')->nullable();
            $table->string('capacidade_cubica')->nullable();
            $table->string('diametro_cursor')->nullable();
            $table->string('taxa_compressao')->nullable();
            $table->string('vela_de_ignicao')->nullable();
            $table->string('potencia_maxima')->nullable();
            $table->string('torque_maximo')->nullable();
            $table->string('sistema_de_admissao')->nullable();
            $table->string('marcha_lenta')->nullable();
            $table->string('capacidade_oleo_sem_troca')->nullable();
            $table->string('capacidade_oleo_com_troca')->nullable();
            $table->string('capacidade_total')->nullable();
            
            // Combustível
            $table->string('alimentacao')->nullable();
            $table->string('diametro_corpo_injecao_eletronica')->nullable();
            $table->string('combustivel')->nullable();
            $table->string('tanque_combustivel')->nullable();
            $table->string('reserva_combustivel')->nullable();
            
            // Eletrônica
            $table->string('ignicao')->nullable();
            $table->string('partida')->nullable();
            $table->string('bateria')->nullable();
            $table->string('saida_alternador')->nullable();
            $table->string('farois')->nullable();
            
            // Transmissão
            $table->string('embreagem')->nullable();
            $table->string('cambio')->nullable();
            $table->string('reducao_final')->nullable();
            $table->string('transmissao_final')->nullable();
            $table->string('qnt_elos_corrente')->nullable();
            $table->string('passo_corrente')->nullable();
            
            // Quadro
            $table->string('tipo_quadro')->nullable();
            
            // Dimensões
            $table->string('comprimento')->nullable();
            $table->string('largura')->nullable();
            $table->string('altura')->nullable();
            $table->string('distancia_min_solo')->nullable();
            $table->string('distancia_entre_eixos')->nullable();
            $table->string('caster')->nullable();
            $table->string('trail')->nullable();
            $table->string('altura_assento')->nullable();
            $table->string('peso_seco')->nullable();
            $table->string('peso_em_ordem_de_marcha')->nullable();
            $table->string('capaxidade_max_carga')->nullable();
            $table->string('peso_bruto_total_max')->nullable();
            
            // Suspensao
            $table->string('suspensao_dianteira')->nullable();
            $table->string('suspensao_traseira')->nullable();
            $table->string('roda_dianteira')->nullable();
            $table->string('roda_traseira')->nullable();
            $table->string('pneu_dianteiro')->nullable();
            $table->string('pneu_traseiro')->nullable();
            
            // Freios
            $table->string('freio_dianteiro')->nullable();
            $table->string('freio_traseiro')->nullable();
            $table->string('categoria')->nullable();
            
            // Outras informações
            $table->json('preco_medio_seguro')->nullable();
            
            // Quadro
            $table->json('dados_brutos')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index('fonte');
            $table->index('marca');
            $table->index('modelo');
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