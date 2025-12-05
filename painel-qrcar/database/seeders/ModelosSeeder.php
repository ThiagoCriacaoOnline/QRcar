<?php

namespace Database\Seeders;

use App\Models\Marca;
use App\Models\Modelo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ModelosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marcas = Marca::all();

        $this->command->info("Iniciando busca de modelos para " . $marcas->count() . " marcas...");

        $bar = $this->command->getOutput()->createProgressBar($marcas->count());

        foreach($marcas as $marca) {
            try {
                $this->buscaModelo($marca);
                $bar->advance();
            } catch (Exception $e) {
                $this->command->error("Erro na marca {$marca->nome}: " . $e->getMessage());
                Log::error("Erro ao buscar modelos para marca {$marca->id}-{$marca->nome}", [
                    'error' => $e->getMessage(),
                    'marca_id' => $marca->id
                ]);
            }
            
            // Pequena pausa para não sobrecarregar a API
            sleep(1);
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('Busca de modelos concluída!');
        
        // Mostra estatísticas
        $totalModelos = Modelo::count();
        $this->command->info("Total de modelos importados: {$totalModelos}");
    }

    private function buscaModelo(Marca $marca)
    {
        $id = $marca->id;
        $nome = $marca->nome;
        $categoria = $marca->categoria;

        $url = "https://parallelum.com.br/fipe/api/v1/{$categoria}/marcas/{$id}/modelos";

        $this->command->info("Buscando modelos para {$nome}...");

        try {
            $response = Http::timeout(30)->retry(3, 1000)->get($url);

            if (!$response->successful()) {
                $this->command->warn("Falha ao buscar modelos para {$nome}. Status: " . $response->status());
                return;
            }

            $data = $response->json();

            if (!isset($data['modelos']) || empty($data['modelos'])) {
                $this->command->info("Nenhum modelo encontrado para {$nome}.");
                return;
            }

            $modelosCount = count($data['modelos']);
            $this->command->info("Encontrados {$modelosCount} modelos para {$nome}.");

            // Processa cada modelo
            foreach ($data['modelos'] as $modeloData) {
                Modelo::updateOrCreate(
                    [
                        'marca_id' => $marca->id,
                        'codigo' => $modeloData['codigo']
                    ],
                    [
                        'nome' => $modeloData['nome'],
                        'categoria' => $categoria
                    ]
                );
            }

            $this->command->info("Modelos da marca {$nome} salvos com sucesso!");

        } catch (Exception $e) {
            $this->command->error("Erro ao buscar modelos para {$nome}: " . $e->getMessage());
            throw $e;
        }
    }
}