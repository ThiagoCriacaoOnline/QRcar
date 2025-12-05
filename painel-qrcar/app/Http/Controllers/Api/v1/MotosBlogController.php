<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\FichaTecnicaMotos;
use App\Services\Scrapers\MotosBlogScrapper;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MotosBlogController extends Controller
{
    public function scrapper(Request $request): JsonResponse
    {
        $inicio = $request->input('inicio');
        $fim = $request->input('fim');

        $scrapper = new MotosBlogScrapper($inicio, $fim);
        
        // Obter o HTML das marcas
        $html = $scrapper->consultarMarcas();
        
        // Verificar se houve erro
        if (is_array($html) && isset($html['erro'])) {
            return response()->json([
                'sucesso' => false,
                'erro' => $html['mensagem']
            ], 500);
        }
        
        $resultado = $scrapper->parseHTMLMarcas($html);
        
        try{
            foreach($resultado['marcas'] as $marca) {
                if(!empty($marca['modelos'])){
                    $ficha = $this->SalvarFicha($marca);
                }
            }

        }catch(Exception $e) {
            return response()->json([
                'sucesso' => false,
                'erro' => $e->getMessage()
            ], 500);
        }
        
        // Retornar como JSON
        return response()->json([
            'sucesso' => true,
            'fonte' => 'motosBlog',
            'data_hora' => now()->toDateTimeString(),
            'dados' => $resultado
        ]);
    }

    public function SalvarFicha(Array $dados)
    {
        try{
            DB::beginTransaction();

            $marca = $dados['titulo'];

            foreach($dados['modelos'] as $modelo) {
                $infoAno = $this->extrairAnoDoTitulo($modelo['titulo']);
                $ficha = $modelo['fichaTecnica'];

                $motor = isset($ficha['Motor']) ? $ficha['Motor'] : [];
                $combustivel = isset($ficha['Combustível']) ? $ficha['Combustível'] : [];
                $eletronica = isset($ficha['Eletrônica']) ? $ficha['Eletrônica'] : [];
                $transmissao = isset($ficha['Transmissão']) ? $ficha['Transmissão'] : [];
                $quadro = isset($ficha['Quadro']) ? $ficha['Quadro'] : [];
                $dimensoes = isset($ficha['Dimensões']) ? $ficha['Dimensões'] : [];
                $suspensao = isset($ficha['Suspensão']) ? $ficha['Suspensão'] : [];
                $freios = isset($ficha['Freios']) ? $ficha['Freios'] : [];
                $outras_infos = isset($ficha['Outras informações']) ? $ficha['Outras informações'] : [];
                $preco_seguro = isset($ficha['Preço médio do Seguro *']) ? $ficha['Preço médio do Seguro *'] : [];
                
                $ficha = new FichaTecnicaMotos([
                'fonte' => 'motosBlog',
                    'marca' => $marca,
                    'modelo' => $modelo['titulo'],
                    'ano' => json_encode($infoAno),
                    'tipoMotor' => isset($motor['Tipo de motor']) ? $motor['Tipo de motor'] : null,
                    'refrigeracao' => isset($motor['Refrigeração']) ? $motor['Refrigeração'] : null,
                    'capacidade_cubica' => isset($motor['Capacidade cúbica']) ? $motor['Capacidade cúbica'] : null,
                    'diametro_cursor' => isset($motor['Diâmetro x Curso']) ? $motor['Diâmetro x Curso'] : null,
                    'taxa_compressao' => isset($motor['Taxa de compressão']) ? $motor['Taxa de compressão'] : null,
                    'vela_de_ignicao' => isset($motor['Vela de ignição']) ? $motor['Vela de ignição'] : null,
                    'potencia_maxima' => isset($motor['Potência máxima']) ? $motor['Potência máxima'] : null,
                    'torque_maximo' => isset($motor['Torque máximo']) ? $motor['Torque máximo'] : null,
                    'sistema_de_admissao' => isset($motor['Sistema de admissão']) ? $motor['Sistema de admissão'] : null,
                    'marcha_lenta' => isset($motor['Marcha lenta']) ? $motor['Marcha lenta'] : null,
                    'capacidade_oleo_sem_troca' => isset($motor['Capacidade de óleo (sem troca de filtro)']) ? $motor['Capacidade de óleo (sem troca de filtro)'] : null,
                    'capacidade_oleo_com_troca' => isset($motor['Capacidade de óleo (com troca de filtro)']) ? $motor['Capacidade de óleo (com troca de filtro)'] : null,
                    'capacidade_total' => isset($motor['Capacidade de óleo (total)']) ? $motor['Capacidade de óleo (total)'] : null,
                    'alimentacao' => isset($combustivel['Alimentação']) ? $combustivel['Alimentação'] : null,
                    'diametro_corpo_injecao_eletronica' => isset($combustivel['Diâmetro do corpo da injeção eletrônica']) ? $combustivel['Diâmetro do corpo da injeção eletrônica'] : null,
                    'combustivel' => isset($combustivel['Combustível']) ? $combustivel['Combustível'] : null,
                    'tanque_combustivel' => isset($combustivel['Tanque de combustível (incluíndo reserva)']) ? $combustivel['Tanque de combustível (incluíndo reserva)'] : null,
                    'reserva_combustivel' => isset($combustivel['Reserva de combustível']) ? $combustivel['Reserva de combustível'] : null,
                    'ignicao' => isset($eletronica['Ignição']) ? $eletronica['Ignição'] : null,
                    'partida' => isset($eletronica['Partida']) ? $eletronica['Partida'] : null,
                    'bateria' => isset($eletronica['Bateria']) ? $eletronica['Bateria'] : null,
                    'saida_alternador' => isset($eletronica['Saída do alternador']) ? $eletronica['Saída do alternador'] : null,
                    'farois' => isset($eletronica['Farois']) ? $eletronica['Farois'] : null,
                    'embreagem' => isset($transmissao['Embreagem']) ? $transmissao['Embreagem'] : null,
                    'cambio' => isset($transmissao['Câmbio']) ? $transmissao['Câmbio'] : null,
                    'reducao_final' => isset($transmissao['Redução final']) ? $transmissao['Redução final'] : null,
                    'transmissao_final' => isset($transmissao['Transmissão final']) ? $transmissao['Transmissão final'] : null,
                    'qnt_elos_corrente' => isset($transmissao['Quantidade de elos da corrente']) ? $transmissao['Quantidade de elos da corrente'] : null,
                    'passo_corrente' => isset($transmissao['Passo da corrente']) ? $transmissao['Passo da corrente'] : null,
                    'tipo_quadro' => isset($quadro['Tipo de quadro']) ? $quadro['Tipo de quadro'] : null,
                    'comprimento' => isset($dimensoes['Comprimento']) ? $dimensoes['Comprimento'] : null,
                    'largura' => isset($dimensoes['Largura']) ? $dimensoes['Largura'] : null,
                    'altura' => isset($dimensoes['Altura']) ? $dimensoes['Altura'] : null,
                    'distancia_min_solo' => isset($dimensoes['Distância mínima do solo']) ? $dimensoes['Distância mínima do solo'] : null,
                    'distancia_entre_eixos' => isset($dimensoes['Distância entre eixos']) ? $dimensoes['Distância entre eixos'] : null,
                    'caster' => isset($dimensoes['Caster']) ? $dimensoes['Caster'] : null,
                    'trail' => isset($dimensoes['Trail']) ? $dimensoes['Trail'] : null,
                    'altura_assento' => isset($dimensoes['Altura do assento']) ? $dimensoes['Altura do assento'] : null,
                    'peso_seco' => isset($dimensoes['Peso seco']) ? $dimensoes['Peso seco'] : null,
                    'peso_em_ordem_de_marcha' => isset($dimensoes['Peso em ordem de marcha']) ? $dimensoes['Peso em ordem de marcha'] : null,
                    'capaxidade_max_carga' => isset($dimensoes['Capacidade máxima de carga']) ? $dimensoes['Capacidade máxima de carga'] : null,
                    'peso_bruto_total_max' => isset($dimensoes['Peso bruto total máximo']) ? $dimensoes['Peso bruto total máximo'] : null,
                    'suspensao_dianteira' => isset($suspensao['Suspensão dianteira']) ? $suspensao['Suspensão dianteira'] : null,
                    'suspensao_traseira' => isset($suspensao['Suspensão traseira']) ? $suspensao['Suspensão traseira'] : null,
                    'roda_dianteira' => isset($suspensao['Roda dianteira']) ? $suspensao['Roda dianteira'] : null,
                    'roda_traseira' => isset($suspensao['Roda traseira']) ? $suspensao['Roda traseira'] : null,
                    'pneu_dianteiro' => isset($suspensao['Pneu dianteiro']) ? $suspensao['Pneu dianteiro'] : null,
                    'pneu_traseiro' => isset($suspensao['Pneu traseiro']) ? $suspensao['Pneu traseiro'] : null,
                    'freio_dianteiro' => isset($freios['Freio dianteiro']) ? $freios['Freio dianteiro'] : null,
                    'freio_traseiro' => isset($freios['Freio traseiro']) ? $freios['Freio traseiro'] : null,
                    'categoria' => isset($outras_infos['Categoria']) ? $outras_infos['Categoria'] : null,
                    'preco_medio_seguro' => json_encode($preco_seguro),
                    'dados_brutos' => json_encode($dados),
                ]);

                $ficha->save();
            }

            DB::commit();

            return true;
        }catch(Exception $e) {
            DB::rollBack();
            throw $e; // Re-lança a exceção para ser capturada no método scrapper
        }
    }

    private function extrairAnoDoTitulo($titulo)
    {
        // Padrões comuns para extrair anos
        $padroes = [
            '/(\d{4})\s*a\s*(\d{4})/',           // 2008 a 2018
            '/(\d{4})\s*-\s*(\d{4})/',           // 2008-2018
            '/(\d{4})\s*à\s*(\d{4})/',           // 2008 à 2018
            '/(\d{4})\s*até\s*(\d{4})/',         // 2008 até 2018
            '/(\d{4})\s*e\s*(\d{4})/',           // 2008 e 2018
            '/\b(\d{4})\b/',                     // Apenas 2008
        ];
        
        foreach ($padroes as $padrao) {
            if (preg_match($padrao, $titulo, $matches)) {
                if (count($matches) >= 3) {
                    // Intervalo de anos (ex: 2008 a 2018)
                    return [
                        'ano_inicio' => (int)$matches[1],
                        'ano_fim' => (int)$matches[2],
                        'intervalo' => "{$matches[1]}-{$matches[2]}",
                        'tipo' => 'intervalo'
                    ];
                } elseif (count($matches) == 2) {
                    // Apenas um ano
                    return [
                        'ano' => (int)$matches[1],
                        'tipo' => 'unico'
                    ];
                }
            }
        }
        
        return null;
    }
}