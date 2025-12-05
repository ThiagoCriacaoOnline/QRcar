<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assinante;
use App\Models\Plano;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AssinantesSeeder extends Seeder
{
    public function run(): void
    {
        $stores = ['google', 'apple', null];
        $statuses = ['ativo', 'inativo', 'suspenso', 'cancelado'];
        $statusesStore = ['active', 'expired', 'canceled', 'refunded'];

        // Buscar planos por tipo
        $planosPF = Plano::where('tipo', 'pf')->pluck('id')->toArray();
        $planosPJ = Plano::where('tipo', 'pj')->pluck('id')->toArray();

        for ($i = 1; $i <= 20; $i++) {

            $nomeFake = fake()->name();
            $tipo = fake()->randomElement(['pf', 'pj']);

            // Selecionar plano conforme o tipo do assinante
            $planoId = $tipo === 'pf'
                ? fake()->randomElement($planosPF ?: [null])
                : fake()->randomElement($planosPJ ?: [null]);

            Assinante::create([
                'nome' => $nomeFake,
                'email' => fake()->unique()->safeEmail(),
                'celular' => '+55 ' . fake()->numberBetween(11, 99) . ' 9' . fake()->numberBetween(1000, 9999) . '-' . fake()->numberBetween(1000, 9999),

                'tipo' => $tipo,
                'document' => $tipo === 'pf'
                    ? fake()->numerify('###########') // 11 dígitos
                    : fake()->numerify('##############'), // 14 dígitos para CNPJ

                'password' => '123456', // Laravel irá hashear automaticamente (mutator)
                'plano_id' => $planoId,

                'inicio_inscricao' => Carbon::now()->subDays(fake()->numberBetween(1, 60)),
                'fim_inscricao' => Carbon::now()->addDays(fake()->numberBetween(1, 60)),
                'status' => fake()->randomElement($statuses),
                'veiculos_extras' => fake()->numberBetween(0, 5),

                // --- Campos de assinatura Google/Apple ---
                'store' => $store = fake()->randomElement($stores),
                'store_subscription_id' => $store ? Str::uuid() : null,
                'purchase_token' => $store === 'google' ? Str::random(32) : null,
                'original_transaction_id' => $store === 'apple' ? Str::uuid() : null,

                'subscription_status' => $store
                    ? fake()->randomElement($statusesStore)
                    : null,

                'subscription_expires_at' => $store
                    ? Carbon::now()->addDays(fake()->numberBetween(-15, 30))
                    : null,

                'last_sync_at' => $store
                    ? Carbon::now()->subDays(fake()->numberBetween(0, 10))
                    : null,

                'is_trial' => $trial = fake()->boolean(),
                'trial_end' => $trial ? Carbon::now()->addDays(7) : null,
            ]);
        }
    }
}
