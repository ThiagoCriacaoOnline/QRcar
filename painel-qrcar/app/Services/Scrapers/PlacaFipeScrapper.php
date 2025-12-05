<?php

namespace App\Services\Scrapers;

use Exception;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Log;

class PlacaFipeScrapper implements PlacaScrapperInterface
{
    private $baseUrl = "http://localhost:3001/scrape?url=https://placafipe.com/placa/";
    private $nomeFonte = "PlacaFipe";
    
    public function consultar(string $placa): array
    {
        $placa = strtoupper(trim($placa));
        
        if (!$this->validarPlaca($placa)) {
            return [
                'sucesso' => false,
                'erro' => 'Formato de placa inválido'
            ];
        }
        
        $url = $this->baseUrl . $placa;
        
        try {
            $html = $this->fazerRequisicaoComDelay($url);
            
            if (!$html) {
                return [
                    'sucesso' => false,
                    'erro' => 'Não foi possível acessar o site',
                    'html' => $html,
                    'url' => $url
                ];
            }
            
            $dados = $this->parseHTML($html, $placa);
            $dados['sucesso'] = true;
            $dados['placa'] = $placa;
            $dados['url_consulta'] = $url;
            $dados['fonte'] = $this->nomeFonte;
            
            return $dados;
            
        } catch (Exception $e) {
            Log::error('Erro ao consultar PlacaFipe', [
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
    
    private function validarPlaca($placa)
    {
        return preg_match('/^[A-Z]{3}[0-9][0-9A-Z][0-9]{2}$/', $placa);
    }


    private function fazerRequisicaoComDelay($url)
    {
        // Delay aleatório entre 1-3 segundos para simular comportamento humano
        sleep(rand(1, 3));
        
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => $this->getRandomUserAgent(),
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_ENCODING => '',
            CURLOPT_HTTPHEADER => [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language: pt-BR,pt;q=0.9,en;q=0.8',
                'Cache-Control: max-age=0',
                'Connection: keep-alive',
                'Upgrade-Insecure-Requests: 1',
            ],
        ]);
        
        $html = curl_exec($ch);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return ($httpCode === 200 && $html) ? $html : false;
    }

    private function getRandomUserAgent()
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
        ];
        
        return $userAgents[array_rand($userAgents)];
    }
    
    private function parseHTML($html, $placa)
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        
        $dados = [];
        
        // Informações básicas do veículo
        $dados['veiculo'] = $this->extrairInfoVeiculo($xpath);
        
        // Dados da Tabela FIPE
        $dados['fipe'] = $this->extrairTabelaFIPE($xpath);
        
        // Informações de IPVA
        $dados['ipva'] = $this->extrairIPVA($xpath);
        
        // Histórico de IPVA
        $dados['historico'] = $this->extrairHistoricoIPVA($xpath);
        
        // Placa Mercosul
        $dados['placa_mercosul'] = $this->extrairPlacaMercosul($xpath);
        
        return $dados;
    }
    
    private function extrairInfoVeiculo($xpath)
    {
        $info = [];
        
        // Descrição do veículo
        $descNode = $xpath->query("//p[contains(., 'A placa')]");
        if ($descNode->length > 0) {
            $info['descricao'] = trim($descNode->item(0)->textContent);
        }
        
        // Quantidade de veículos similares
        $quantNode = $xpath->query("//p[contains(., 'Foram registrados')]");
        if ($quantNode->length > 0) {
            preg_match('/\d+[\d.]*\d+/', $quantNode->item(0)->textContent, $matches);
            $info['quantidade_similares'] = $matches[0] ?? null;
        }
        
        // Dados da tabela FIPE
        $rows = $xpath->query("//table[@class='fipeTablePriceDetail']//tr");
        foreach ($rows as $row) {
            $cells = $xpath->query('./td', $row);
            if ($cells->length === 2) {
                $chave = trim(str_replace(':', '', $cells->item(0)->textContent));
                $valor = trim($cells->item(1)->textContent);
                
                // Remover tags HTML do valor
                $valor = strip_tags($valor);
                
                $info[$this->normalizarChave($chave)] = $valor;
            }
        }
        
        return $info;
    }
    
    private function extrairTabelaFIPE($xpath)
    {
        $fipe = [];
        
        // Código FIPE
        $codigoNode = $xpath->query("//table[@class='fipe-desktop']//tr[2]/td[1]");
        if ($codigoNode->length > 0) {
            $fipe['codigo'] = trim($codigoNode->item(0)->textContent);
        }
        
        // Modelo
        $modeloNode = $xpath->query("//table[@class='fipe-desktop']//tr[2]/td[2]");
        if ($modeloNode->length > 0) {
            $fipe['modelo'] = trim($modeloNode->item(0)->textContent);
        }
        
        // Valor
        $valorNode = $xpath->query("//table[@class='fipe-desktop']//tr[2]/td[3]");
        if ($valorNode->length > 0) {
            $fipe['valor'] = trim($valorNode->item(0)->textContent);
        }
        
        return $fipe;
    }
    
    private function extrairIPVA($xpath)
    {
        $ipva = [];
        
        // Comparação entre estados
        $ipva['comparacao_estados'] = $this->extrairComparacaoEstados($xpath);
        
        return $ipva;
    }
    
    private function extrairComparacaoEstados($xpath)
    {
        $comparacao = [];
        
        $tables = $xpath->query("//table[@class='placa-ipva']");
        
        foreach ($tables as $table) {
            $headers = $xpath->query('./tr[1]/td', $table);
            $headerTexts = [];
            foreach ($headers as $header) {
                $headerTexts[] = trim($header->textContent);
            }
            
            if (in_array('Estado', $headerTexts)) {
                $rows = $xpath->query('./tr[position() > 1]', $table);
                
                foreach ($rows as $row) {
                    $cells = $xpath->query('./td', $row);
                    if ($cells->length === count($headerTexts)) {
                        $estado = [];
                        foreach ($cells as $index => $cell) {
                            $estado[$this->normalizarChave($headerTexts[$index])] = trim($cell->textContent);
                        }
                        $comparacao[] = $estado;
                    }
                }
                break;
            }
        }
        
        return $comparacao;
    }
    
    private function extrairHistoricoIPVA($xpath)
    {
        $historico = [];
        
        $tables = $xpath->query("//table[.//tr[contains(., 'Ano IPVA')]]");
        
        if ($tables->length > 0) {
            $rows = $xpath->query('.//tr[position() > 1]', $tables->item(0));
            
            foreach ($rows as $row) {
                $cells = $xpath->query('./td', $row);
                if ($cells->length === 3) {
                    $historico[] = [
                        'ano' => trim($cells->item(0)->textContent),
                        'valor_venal' => trim($cells->item(1)->textContent),
                        'valor_ipva' => trim($cells->item(2)->textContent)
                    ];
                }
            }
        }
        
        return $historico;
    }
    
    private function extrairPlacaMercosul($xpath)
    {
        $placaNode = $xpath->query("//p[contains(., 'No novo sistema mercosul, a placa será')]");
        if ($placaNode->length > 0) {
            $texto = $placaNode->item(0)->textContent;
            preg_match("/'([A-Z0-9]+)'/", $texto, $matches);
            return $matches[1] ?? null;
        }
        return null;
    }
    
    private function normalizarChave($chave)
    {
        $chave = strtolower($chave);
        $chave = preg_replace('/[^a-z0-9]/', '_', $chave);
        $chave = preg_replace('/_+/', '_', $chave);
        return trim($chave, '_');
    }
}