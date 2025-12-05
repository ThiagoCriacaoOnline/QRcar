<?php

namespace App\Services\Scrapers;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WdApiScrapper implements PlacaScrapperInterface
{
    private $baseUrl = "https://wdapi2.com.br/consulta/";
    private $nomeFonte = "WdApi";
    private $token;
    
    public function __construct()
    {
        $this->token = '0c090f24969f4d3732ccd0afcd338064';
    }
    
    public function consultar(string $placa): array
    {
        $placa = strtoupper(trim($placa));
        
        if (!$this->validarPlaca($placa)) {
            return [
                'sucesso' => false,
                'erro' => 'Formato de placa inválido'
            ];
        }
        
        if (empty($this->token)) {
            return [
                'sucesso' => false,
                'erro' => 'Token da API não configurado'
            ];
        }
        
        $url = $this->baseUrl . $placa . '/' . $this->token;
        
        try {
            $response = Http::timeout(30)
                ->retry(3, 100)
                ->get($url);
            
            if (!$response->successful()) {
                return $this->tratarErroApi($response->status(), $response->json());
            }
            
            $dadosApi = $response->json();
            
            if (isset($dadosApi['message']) && strpos($dadosApi['message'], 'erro') !== false) {
                return [
                    'sucesso' => false,
                    'erro' => $dadosApi['message']
                ];
            }
            
            $dados = $this->parseApiResponse($dadosApi, $placa);
            $dados['sucesso'] = true;
            $dados['placa'] = $placa;
            $dados['url_consulta'] = $url;
            $dados['fonte'] = $this->nomeFonte;
            
            return $dados;
            
        } catch (Exception $e) {
            Log::error('Erro ao consultar WDAPI', [
                'placa' => $placa,
                'erro' => $e->getMessage()
            ]);
            
            return [
                'sucesso' => false,
                'erro' => 'Erro durante a consulta: ' . $e->getMessage()
            ];
        }
    }
    
    public function getNomeFonte(): string
    {
        return $this->nomeFonte;
    }
    
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }
    
    public function verificarSaldo(): array
    {
        if (empty($this->token)) {
            return [
                'sucesso' => false,
                'erro' => 'Token da API não configurado'
            ];
        }
        
        try {
            $response = Http::timeout(10)
                ->get("https://wdapi2.com.br/saldo/{$this->token}");
            
            if ($response->successful()) {
                $saldo = $response->json();
                return [
                    'sucesso' => true,
                    'saldo' => $saldo['qtdConsultas'] ?? 0
                ];
            }
            
            return [
                'sucesso' => false,
                'erro' => 'Não foi possível verificar o saldo'
            ];
            
        } catch (Exception $e) {
            return [
                'sucesso' => false,
                'erro' => $e->getMessage()
            ];
        }
    }
    
    private function validarPlaca($placa)
    {
        return preg_match('/^[A-Z]{3}[0-9][0-9A-Z][0-9]{2}$/', $placa);
    }
    
    private function tratarErroApi($statusCode, $response)
    {
        $erros = [
            400 => 'URL incorreta',
            401 => 'Placa inválida',
            402 => 'Token inválido',
            406 => 'Sem resultados para a placa',
            429 => 'Limite de consultas atingido'
        ];
        
        $mensagem = $erros[$statusCode] ?? 'Erro desconhecido na API';
        
        return [
            'sucesso' => false,
            'erro' => $mensagem,
            'codigo_erro' => $statusCode
        ];
    }
    
    private function parseApiResponse(array $dadosApi, string $placa): array
    {
        $dados = [];
        
        // Informações básicas do veículo
        $dados['veiculo'] = $this->extrairInfoVeiculo($dadosApi);
        
        // Dados da Tabela FIPE
        $dados['fipe'] = $this->extrairTabelaFIPE($dadosApi);
        
        // Informações de IPVA (não disponível na API, mas mantemos a estrutura)
        $dados['ipva'] = [
            'fonte_api' => 'Dados de IPVA não disponíveis nesta fonte'
        ];
        
        // Placa Mercosul
        $dados['placa_mercosul'] = $dadosApi['placa'] ?? null;
        $dados['placa_antiga'] = $dadosApi['placa_alternativa'] ?? null;
        
        // Dados extras da API
        $dados['api_data'] = [
            'situacao' => $dadosApi['situacao'] ?? null,
            'mensagem_retorno' => $dadosApi['mensagemRetorno'] ?? null,
            'origem' => $dadosApi['origem'] ?? null,
            'logo' => $dadosApi['logo'] ?? null
        ];
        
        return $dados;
    }
    
    private function extrairInfoVeiculo(array $dadosApi): array
    {
        $info = [];
        
        $info['marca'] = $dadosApi['MARCA'] ?? $dadosApi['marca'] ?? null;
        $info['modelo'] = $dadosApi['MODELO'] ?? $dadosApi['modelo'] ?? null;
        $info['versao'] = $dadosApi['VERSAO'] ?? $dadosApi['submodelo'] ?? null;
        $info['ano'] = $dadosApi['ano'] ?? null;
        $info['ano_modelo'] = $dadosApi['anoModelo'] ?? null;
        $info['cor'] = $dadosApi['cor'] ?? null;
        $info['chassi'] = $dadosApi['chassi'] ?? null;
        $info['combustivel'] = $dadosApi['extra']['combustivel'] ?? null;
        $info['municipio'] = $dadosApi['municipio'] ?? null;
        $info['uf'] = $dadosApi['uf'] ?? null;
        
        // Dados do extra
        if (isset($dadosApi['extra'])) {
            $extra = $dadosApi['extra'];
            $info['cilindradas'] = $extra['cilindradas'] ?? null;
            $info['quantidade_passageiros'] = $extra['quantidade_passageiro'] ?? null;
            $info['especie'] = $extra['especie'] ?? null;
            $info['segmento'] = $extra['segmento'] ?? null;
            $info['tipo_veiculo'] = $extra['tipo_veiculo'] ?? null;
            $info['nacionalidade'] = $extra['nacionalidade'] ?? null;
        }
        
        return $info;
    }
    
    private function extrairTabelaFIPE(array $dadosApi): array
    {
        $fipe = [];
        
        if (isset($dadosApi['fipe']['dados'][0])) {
            $dadosFipe = $dadosApi['fipe']['dados'][0];
            
            $fipe['codigo'] = $dadosFipe['codigo_fipe'] ?? null;
            $fipe['modelo'] = $dadosFipe['texto_modelo'] ?? null;
            $fipe['valor'] = $dadosFipe['texto_valor'] ?? null;
            $fipe['mes_referencia'] = $dadosFipe['mes_referencia'] ?? null;
            $fipe['combustivel'] = $dadosFipe['combustivel'] ?? null;
            $fipe['ano_modelo'] = $dadosFipe['ano_modelo'] ?? null;
        }
        
        return $fipe;
    }
}