<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\FichaTecnicaCarros;
use App\Services\Scrapers\ShopCarScrapper;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShopCarController extends Controller
{
    public function index()
    {
        set_time_limit(0); 
        ini_set('max_execution_time', 0);

        $shopService = new ShopCarScrapper();

        $ultimaFicha = FichaTecnicaCarros::orderByRaw('CAST(id_fonte AS UNSIGNED) DESC')->first();

        if (!$ultimaFicha) {
            $ultimoId = 13;
        } else {
            $ultimoId = (int) $ultimaFicha->id_fonte;
        }


        try {
            DB::beginTransaction();

            $testes = [];
            $total = 5172;
            $processados = 0;

            for ($i = $ultimoId + 1; $i <= $ultimoId + 10; $i++) {

                if ($i > $total) {
                    break;
                }

                // Evita duplicados
                if (FichaTecnicaCarros::where('id_fonte', $i)->exists()) {
                    continue;
                }

                $dados = $shopService->consultarCompleto($i);

                if (empty($dados)) {
                    usleep(500000); 
                    $dados = $shopService->consultarCompleto($i);
                }

                if (empty($dados)) {
                    Log::warning("ShopCar sem retorno para ID: {$i}");
                    continue;
                }

                $testes[$i] = $dados;

                if($dados['titulo'] && 
                    !empty($dados['motorizacao']) && 
                    !empty($dados['desempenho']) && 
                    !empty($dados['suspensao_freio_roda']) &&
                    !empty($dados['dimensoes'])){

                        try {

                            $fichaTecnicaCarro = new FichaTecnicaCarros([
                                "fonte" => "ShopCar",
                                "titulo" => $dados['titulo'] ?? null,
        
                                "motorizacao"     => $dados['motorizacao']['motorizacao'] ?? null,
                                "tipo_motor"      => $dados['motorizacao']['tipo'] ?? null,
                                "valvulas"        => $dados['motorizacao']['valvulas'] ?? null,
                                "alimentacao"     => $dados['motorizacao']['alimentação'] ?? null,
                                "posicao_motor"   => $dados['motorizacao']['posição'] ?? null,
                                "combustivel"     => $dados['motorizacao']['combustível'] ?? null,
                                "potencia_cv"     => $dados['motorizacao']['potência (cv)'] ?? null,
                                "cilindrada_cm3"  => $dados['motorizacao']['cilindradas (cm3)'] ?? null,
                                "torque_kgfm"     => $dados['motorizacao']['torque (kgf.m)'] ?? null,
                                "direcao"         => $dados['motorizacao']['direção'] ?? null,
                                "tracao"          => $dados['motorizacao']['tração'] ?? null,
                                "transmissao"     => $dados['motorizacao']['transmissão'] ?? null,
        
                                "velocidade_max_kmh" =>$dados['desempenho']['velocidade máx (km/h)'] ?? 0,
                                "tempo_0_100_kmh_s"  => $dados['desempenho']['tempo 0-100km/h'] ?? null,
                                "consumo_cidade_kml" => $dados['desempenho']['consumo cidade (km/l)'] ?? null,
                                "consumo_estrada_kml" => $dados['desempenho']['consumo estrada (km/l)'] ?? null,
        
                                "suspensao_dianteira" => $dados['suspensao_freio_roda']['suspensão dianteira'] ?? null,
                                "suspensao_traseira"   => $dados['suspensao_freio_roda']['suspensão traseira'] ?? null,
                                "freio_dianteiro"      => $dados['suspensao_freio_roda']['freio dianteiro'] ?? null,
                                "freio_traseiro"       => $dados['suspensao_freio_roda']['freio traseiro'] ?? null,
                                "roda"                  => $dados['suspensao_freio_roda']['roda'] ?? null,
                                "pneu"                  => $dados['suspensao_freio_roda']['pneu'] ?? null,
        
                                "comprimento_mm"     =>$dados['dimensoes']['comprimento_mm'] ?? null,
                                "entre_eixos_mm"      =>$dados['dimensoes']['entre_eixos_mm'] ?? null,
                                "altura_mm"           =>$dados['dimensoes']['altura_mm'] ?? null,
                                "largura_mm"          =>$dados['dimensoes']['largura_mm'] ?? null,
                                "peso_bruto_kg"        =>$dados['dimensoes']['peso_bruto_kg'] ?? null,
                                "capacidade_tanque_l"  =>$dados['dimensoes']['capacidade_tanque_l'] ?? null,
                                "portas"                =>$dados['dimensoes']['portas'] ?? null,
                                "ocupantes"             =>$dados['dimensoes']['ocupantes'] ?? null,
                                "volume_cacamba_l"             =>$dados['dimensoes']['volume_cacamba_l'] ?? null,
                                "volume_atras_banco_l"             =>$dados['dimensoes']['volume_atras_banco_l'] ?? null,
        
                                "dados_brutos" => json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
        
                                "foto_principal" => null,
                                "url_fonte" => null,
                                "id_fonte" => $i,
                            ]);
        
                            $fichaTecnicaCarro->save();
                            $processados++;
        
                        } catch (Exception $e) {
                            dd($e->getMessage());
                            Log::error("Erro ao salvar ficha ID {$i}: " . $e->getMessage());
                        }
                        sleep(1);
                    }
            }

            DB::commit();

            $faltam = $total - ($ultimoId + $processados);

            if ($faltam < 0) {
                $faltam = 0;
            }

            return response()->json([
                "status" => "importação finalizada com sucesso",
                "total_fonte" => $total,
                "ultimo_id_banco" => $ultimoId,
                "processados_nesta_execucao" => $processados,
                "faltam" => $faltam,
                "teste" => $testes
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                "erro" => true,
                "mensagem" => $e->getMessage()
            ], 500);
        }
    }

    public function vincularMarcasAosModelos()
    {
        set_time_limit(0); 
        ini_set('max_execution_time', 0);

        $shopService = new ShopCarScrapper();
    }

    public function dashboard()
    {
        return view('shopcar.index');
    }

}
