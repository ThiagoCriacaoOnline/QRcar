<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MarcasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Caminho para o arquivo JSON
        $jsons = [
            "carros" => database_path('jsons/carros.json'),
            "motos" => database_path('jsons/motos.json'),
            "caminhoes" => database_path('jsons/caminhao.json')
        ];

        foreach ($jsons as $key => $caminhoJson) {
            $this->validateArchive($caminhoJson);
            $jsonContent = File::get($caminhoJson);
            $marcas = json_decode($jsonContent, true);

            if (empty($marcas)) {
                $this->command->info("Nenhuma marca encontrada de $key no arquivo JSON.");
                return;
            }

            $this->command->info("Importando " . count($marcas) . " marcas de $key...");
            $bar = $this->command->getOutput()->createProgressBar(count($marcas));

            foreach ($marcas as $marcaData) {
                $dadosMarca = [
                    'id_origin' => $marcaData['code'],
                    'nome' => $marcaData['name'],
                    'categoria' => $marcaData['categoria'],
                ];

                Marca::updateOrCreate($dadosMarca);

                $bar->advance();
            }

            $bar->finish();
            $this->command->newLine();
            $this->command->info('Marcas importadas com sucesso!');
        
        } 
    }

    private function validateArchive($jsonFile){
        if (!File::exists($jsonFile)) {
            $this->command->error("Arquivo JSON não encontrado: {$jsonFile}");
            return;
        }
    }
}