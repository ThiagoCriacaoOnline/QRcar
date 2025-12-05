<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Services\Scrapers\FipeApiScrapper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FipeController extends Controller
{
    private $fipeService;
    
    public function __construct()
    {
        $this->fipeService = new FipeApiScrapper();
    }
    
    /**
     * Consultar FIPE por código
     */
    public function consultarPorCodigo(string $codigoFipe): JsonResponse
    {
        $resultado = $this->fipeService->consultarPorCodigoFipe($codigoFipe);
        $statusCode = $resultado['sucesso'] ? 200 : 400;
        
        return response()->json($resultado, $statusCode);
    }
    
    /**
     * Listar marcas
     */
    public function marcas(string $tipo = 'cars'): JsonResponse
    {
        $marcas = $this->fipeService->getMarcas($tipo);
        
        return response()->json([
            'sucesso' => true,
            'tipo_veiculo' => $tipo,
            'marcas' => $marcas
        ]);
    }
    
    /**
     * Listar referências (meses/anos)
     */
    public function referencias(): JsonResponse
    {
        $referencias = $this->fipeService->getReferencias();
        
        return response()->json([
            'sucesso' => true,
            'referencias' => $referencias
        ]);
    }
    
    /**
     * Consulta completa FIPE
     */
    public function consultaCompleta(Request $request): JsonResponse
    {
        $request->validate([
            'codigo_fipe' => 'required|string',
            'ano' => 'sometimes|string'
        ]);
        
        $codigoFipe = $request->input('codigo_fipe');
        $ano = $request->input('ano');
        
        $resultado = $this->fipeService->consultarPorCodigoFipe($codigoFipe);
        
        $statusCode = $resultado['sucesso'] ? 200 : 400;
        return response()->json($resultado, $statusCode);
    }
}