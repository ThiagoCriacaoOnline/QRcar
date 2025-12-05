<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Assinante extends Model
{

    protected $fillable = [
        'nome',
        'email',
        'celular',
        'tipo',
        'document',
        'password',
        'plano_id',
        'inicio_inscricao',
        'fim_inscricao',
        'status',
        'veiculos_extras',

        // Campos de assinatura via Google/Apple
        'store',
        'store_subscription_id',
        'purchase_token',
        'original_transaction_id',
        'subscription_status',
        'subscription_expires_at',
        'last_sync_at',
        'is_trial',
        'trial_end'
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'subscription_expires_at' => 'datetime',
            'last_sync_at'           => 'datetime',
            'trial_end'              => 'datetime',
            'inicio_inscricao'       => 'datetime',
            'fim_inscricao'          => 'datetime',
            'is_trial'               => 'boolean',
        ];
    }

    public function initials(): string
    {
        return Str::of($this->nome)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function veiculos()
    {
        return $this->hasMany(Veiculo::class);
    }

    public function plano()
    {
        return $this->belongsTo(Plano::class, 'plano_id');
    }
}
