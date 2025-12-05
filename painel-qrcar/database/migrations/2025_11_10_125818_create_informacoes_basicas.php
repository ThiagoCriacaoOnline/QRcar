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
        // Tabela de Marcas
        if(!Schema::hasTable('marcas')) {
            Schema::create('marcas', function (Blueprint $table) {
                $table->id();
                $table->string('nome');
                $table->string('logo')->nullable();
                $table->timestamps();
            });
        }

        // Tabela de Modelos
        if(!Schema::hasTable('modelos')) {
            Schema::create('modelos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('marca_id')->constrained('marcas');
                $table->string('nome');
                $table->string('submodelo')->nullable();
                $table->string('versao')->nullable();
                $table->string('grupo')->nullable();
                $table->string('segmento')->nullable();
                $table->string('sub_segmento')->nullable();
                $table->timestamps();
            });
        }

        // Tabela de Veículos
        if(!Schema::hasTable('veiculos')) {
            Schema::create('veiculos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('modelo_id')->constrained('modelos');
                
                // Informações básicas
                $table->string('placa')->unique();
                $table->string('placa_alternativa')->nullable();
                $table->string('chassi')->nullable();
                $table->string('cor');
                $table->string('ano');
                $table->string('ano_modelo');
                $table->string('origem')->nullable(); // NACIONAL, IMPORTADO
                
                // Localização
                $table->string('uf');
                $table->string('municipio');
                
                // Situação
                $table->string('codigo_situacao');
                $table->string('situacao'); // Sem restrição, etc
                $table->string('situacao_veiculo')->nullable(); // S, N
                $table->string('situacao_chassi')->nullable(); // N
                
                // Datas importantes
                $table->timestamp('data_consulta');
                $table->date('data_atualizacao_caracteristicas')->nullable();
                $table->date('data_atualizacao_roubo_furto')->nullable();
                $table->date('data_atualizacao_alarme')->nullable();
                
                $table->timestamps();
            });
        }

        // Tabela de Características Técnicas
        if(!Schema::hasTable('caracteristicas_tecnicas')) {
            Schema::create('caracteristicas_tecnicas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('veiculo_id')->constrained('veiculos');
                
                $table->string('combustivel')->nullable(); // Alcool / Gasolina
                $table->string('cilindradas')->nullable(); // 1599
                $table->string('quantidade_passageiro')->nullable(); // 5
                $table->string('especie')->nullable(); // Passageiro
                $table->string('tipo_veiculo')->nullable(); // Automovel
                $table->string('tipo_carroceria')->nullable(); // NAO APLICAVEL
                $table->string('caixa_cambio')->nullable();
                $table->string('eixos')->nullable(); // 2
                $table->string('eixo_traseiro_dif')->nullable();
                $table->string('terceiro_eixo')->nullable();
                $table->string('peso_bruto_total')->nullable(); // 158
                $table->string('cap_maxima_tracao')->nullable(); // 198
                $table->string('tipo_montagem')->nullable(); // 1
                $table->string('nacionalidade')->nullable(); // Nacional
                $table->string('carroceria')->nullable();
                
                $table->timestamps();
            });
        }

        // Tabela de Documentos
        if(!Schema::hasTable('documentos_veiculo')) {
            Schema::create('documentos_veiculo', function (Blueprint $table) {
                $table->id();
                $table->foreignId('veiculo_id')->constrained('veiculos');
                
                $table->string('tipo_doc_prop')->nullable(); // Fisica, Juridica
                $table->string('tipo_doc_faturado')->nullable(); // Juridica
                $table->string('tipo_doc_importadora')->nullable(); // Outros
                $table->string('uf_faturado')->nullable(); // RS
                
                $table->timestamps();
            });
        }

        // Tabela de Valores FIPE
        if(!Schema::hasTable('valores_fipe')) {
            Schema::create('valores_fipe', function (Blueprint $table) {
                $table->id();
                $table->foreignId('veiculo_id')->constrained('veiculos');
                
                $table->string('codigo_fipe')->nullable(); // 005225-6
                $table->integer('codigo_marca')->nullable(); // 59
                $table->string('codigo_modelo')->nullable(); // 2368
                $table->string('combustivel')->nullable(); // Gasolina
                $table->string('sigla_combustivel')->nullable(); // G
                $table->string('ano_modelo')->nullable(); // 2007
                $table->string('mes_referencia')->nullable(); // maio de 2022
                $table->integer('referencia_fipe')->nullable(); // 285
                $table->decimal('valor', 10, 2)->nullable(); // 28799.00
                $table->string('texto_valor')->nullable(); // R$ 28.799,00
                $table->integer('tipo_modelo')->nullable(); // 1
                $table->string('texto_marca')->nullable(); // VW - VolksWagen
                $table->string('texto_modelo')->nullable(); // CROSSFOX 1.6 Mi Total Flex 8V 5p
                $table->integer('score')->nullable(); // 101
                
                $table->timestamps();
            });
        }

        // Tabela de Logs de Consulta
        if(!Schema::hasTable('logs_consulta')) {
            Schema::create('logs_consulta', function (Blueprint $table) {
                $table->id();
                $table->foreignId('veiculo_id')->constrained('veiculos');
                $table->string('placa_consultada');
                $table->text('resposta_api');
                $table->string('codigo_retorno');
                $table->string('mensagem_retorno');
                $table->string('token')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs_consulta');
        Schema::dropIfExists('valores_fipe');
        Schema::dropIfExists('documentos_veiculo');
        Schema::dropIfExists('caracteristicas_tecnicas');
        Schema::dropIfExists('veiculos');
        Schema::dropIfExists('modelos');
        Schema::dropIfExists('marcas');
    }
};