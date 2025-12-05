<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Services\PlacaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IPVAController extends Controller
{
    private $placaService;
    
    public function __construct(PlacaService $placaService)
    {
        $this->placaService = $placaService;
    }
    
    /**
     * Consultar IPVA com fallback automático entre fontes
     */
    public function consultarPorPlaca(string $placa): JsonResponse
    {
        $resultado = $this->placaService->consultar($placa);
        $statusCode = $resultado['sucesso'] ? 200 : 400;
        
        return response()->json($resultado, $statusCode);
    }
    
    /**
     * Consultar IPVA em fonte específica
     */
    public function consultarPorFonte(string $placa, string $fonte): JsonResponse
    {
        $resultado = $this->placaService->consultar($placa, $fonte);
        $statusCode = $resultado['sucesso'] ? 200 : 400;
        
        return response()->json($resultado, $statusCode);
    }
    
    /**
     * Consultar via POST
     */
    public function consultar(Request $request): JsonResponse
    {
        $request->validate([
            'placa' => 'required|string|min:7|max:7',
            'fonte' => 'sometimes|string' // opcional
        ]);
        
        $placa = $request->input('placa');
        $fonte = $request->input('fonte');
        
        $resultado = $fonte 
            ? $this->placaService->consultar($placa, $fonte)
            : $this->placaService->consultar($placa);
            
        $statusCode = $resultado['sucesso'] ? 200 : 400;
        
        return response()->json($resultado, $statusCode);
    }
    
    /**
     * Listar fontes disponíveis
     */
    public function fontes(): JsonResponse
    {
        $fontes = $this->placaService->getFontesDisponiveis();
        
        return response()->json([
            'sucesso' => true,
            'fontes' => $fontes
        ]);
    }
    
    /**
     * Verificar saldo da API
     */
    public function saldo(): JsonResponse
    {
        $saldo = $this->placaService->verificarSaldoApi();
        
        return response()->json($saldo);
    }
}