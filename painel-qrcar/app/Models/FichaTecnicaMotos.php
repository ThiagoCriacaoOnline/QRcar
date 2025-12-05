<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FichaTecnicaMotos extends Model
{
    protected $table = "ficha_tecnica_motos";

    protected $fillable = [
        'fonte',
        'marca',
        'modelo',
        'ano',
        'tipoMotor',
        'refrigeracao',
        'capacidade_cubica',
        'diametro_cursor',
        'taxa_compressao',
        'vela_de_ignicao',
        'potencia_maxima',
        'torque_maximo',
        'sistema_de_admissao',
        'marcha_lenta',
        'capacidade_oleo_sem_troca',
        'capacidade_oleo_com_troca',
        'capacidade_total',
        'alimentacao',
        'diametro_corpo_injecao_eletronica',
        'combustivel',
        'tanque_combustivel',
        'reserva_combustivel',
        'ignicao',
        'partida',
        'bateria',
        'saida_alternador',
        'farois',
        'embreagem',
        'cambio',
        'reducao_final',
        'transmissao_final',
        'qnt_elos_corrente',
        'passo_corrente',
        'tipo_quadro',
        'comprimento',
        'largura',
        'altura',
        'distancia_min_solo',
        'distancia_entre_eixos',
        'caster',
        'trail',
        'altura_assento',
        'peso_seco',
        'peso_em_ordem_de_marcha',
        'capaxidade_max_carga',
        'peso_bruto_total_max',
        'suspensao_dianteira',
        'suspensao_traseira',
        'roda_dianteira',
        'roda_traseira',
        'pneu_dianteiro',
        'pneu_traseiro',
        'freio_dianteiro',
        'freio_traseiro',
        'categoria',
        'preco_medio_seguro',
        
        // Dados adicionais
        'dados_brutos',
    ];

    

    

    
}