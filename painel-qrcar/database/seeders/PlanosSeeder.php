<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('planos')->insert([
            [
                'nome' => 'Plano Básico PF',
                'tipo' => 'pf',
                'descricao' => 'Plano ideal para pessoas físicas que estão começando.',
                'preco' => 19.90,
                'duracao_dias' => 30,
                'limite_de_veiculos' => 1,
                'preco_por_veiculo_extra' => 5.90,
                'recursos' => json_encode([
                    'Acesso básico',
                    '1 veículo incluído',
                    'Suporte via email'
                ]),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nome' => 'Plano Profissional PF',
                'tipo' => 'pf',
                'descricao' => 'Para pessoas físicas que precisam de mais liberdade.',
                'preco' => 39.90,
                'duracao_dias' => 30,
                'limite_de_veiculos' => 3,
                'preco_por_veiculo_extra' => 4.90,
                'recursos' => json_encode([
                    'Acesso completo',
                    'Até 3 veículos',
                    'Suporte prioritário',
                    'Histórico de consultas'
                ]),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nome' => 'Plano Premium PF',
                'tipo' => 'pf',
                'descricao' => 'Para quem quer tudo ilimitado.',
                'preco' => 79.90,
                'duracao_dias' => 30,
                'limite_de_veiculos' => 10,
                'preco_por_veiculo_extra' => 3.90,
                'recursos' => json_encode([
                    'Acesso ilimitado',
                    'Até 10 veículos',
                    'Suporte premium',
                    'Relatórios avançados',
                    'Sincronização em tempo real'
                ]),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ===== PLANOS PARA PJ =====
            [
                'nome' => 'Plano Empresarial PJ',
                'tipo' => 'pj',
                'descricao' => 'Plano para pequenas empresas.',
                'preco' => 99.90,
                'duracao_dias' => 30,
                'limite_de_veiculos' => 20,
                'preco_por_veiculo_extra' => 2.90,
                'recursos' => json_encode([
                    'Acesso empresarial',
                    'Até 20 veículos',
                    'Suporte empresarial',
                    'Dashboard administrativo'
                ]),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nome' => 'Plano Corporativo PJ',
                'tipo' => 'pj',
                'descricao' => 'Para grandes empresas que precisam de volume.',
                'preco' => 199.90,
                'duracao_dias' => 30,
                'limite_de_veiculos' => 50,
                'preco_por_veiculo_extra' => 1.90,
                'recursos' => json_encode([
                    'Até 50 veículos',
                    'Suporte dedicado',
                    'Relatórios avançados',
                    'API de integração'
                ]),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
