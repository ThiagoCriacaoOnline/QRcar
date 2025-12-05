<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'modelo_id',
        'marca_id',
        'placa',
        'placa_alternativa',
        'chassi',
        'cor',
        'ano',
        'ano_modelo',
        'origem',
        'uf',
        'municipio',
        'codigo_situacao',
        'situacao',
        'situacao_veiculo',
        'situacao_chassi',
        'data_consulta',
        'data_atualizacao_caracteristicas',
        'data_atualizacao_roubo_furto',
        'data_atualizacao_alarme',
    ];

    protected $casts = [
        'modelo_id' => 'integer',
        'ano' => 'integer',
        'ano_modelo' => 'integer',
        'codigo_situacao' => 'integer',
        'data_consulta' => 'datetime',
        'data_atualizacao_caracteristicas' => 'datetime',
        'data_atualizacao_roubo_furto' => 'datetime',
        'data_atualizacao_alarme' => 'datetime',
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function modelo()
    {
        return $this->belongsTo(Modelo::class);
    }

    public function assinante()
    {
        return $this->belongsTo(Assinante::class);
    }
}
