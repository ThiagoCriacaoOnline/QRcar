<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    use HasFactory;

    protected $fillable = [
        "nome",
        "logo",
        'categoria',
        'id_origin'
    ];

    protected $casts = [
        'categoria' => 'string',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];

    const CATEGORIAS = [
        'carros',
        'motos', 
        'caminhoes'
    ];

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public static function categoriaValida($categoria)
    {
        return in_array($categoria, self::CATEGORIAS);
    }

    public function modelos()
    {
        return $this->hasMany(Modelo::class, 'marca_id');
    }

    public function veiculos()
    {
        return $this->hasMany(Veiculo::class, 'modelo_id');
    }

}
