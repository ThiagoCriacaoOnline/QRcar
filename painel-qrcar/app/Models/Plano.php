<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plano extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'planos';

    protected $fillable = [
        'nome',
        'tipo',
        'descricao',
        'preco',
        'duracao_dias',
        'limite_de_veiculos',
        'preco_por_veiculo_extra',
        'recursos',
        'status',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'preco_por_veiculo_extra' => 'decimal:2',
        'status' => 'boolean',
        'recursos' => 'array', // JSON para array automático
    ];

    /**
     * Um plano pode ter muitos assinantes
     */
    public function assinantes()
    {
        return $this->hasMany(Assinante::class, 'plano_id');
    }
}
