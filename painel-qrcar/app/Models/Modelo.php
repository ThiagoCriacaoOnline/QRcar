<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modelo extends Model
{
    use HasFactory;

    protected $fillable = [
        'marca_id',
        'nome',
        'submodelo',
        'versao',
        'grupo',
        'segmento',
        'sub_segmento'
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function veiculos()
    {
        return $this->hasMany(Veiculo::class, 'modelo_id');
    }
}
