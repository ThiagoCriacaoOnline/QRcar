<?php

namespace App\Services\Scrapers;

use Exception;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Log;

class KePlacaScrapper implements PlacaScrapperInterface
{
    private $baseUrl = "http://localhost:3001/scrape?url=https://www.keplaca.com/placa?placa-fipe=";
    private $nomeFonte = "KePlaca";
    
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
            $html = $this->fazerRequisicao($url);
            if (!$html) {
                return [
                    'sucesso' => false,
                    'erro' => 'Não foi possível acessar o site'
                ];
            }
            
            $dados = $this->parseHTML($html, $placa);
            $dados['sucesso'] = true;
            $dados['placa'] = $placa;
            $dados['url_consulta'] = $url;
            $dados['fonte'] = $this->nomeFonte;
            
            return $dados;
            
        } catch (Exception $e) {
            Log::error('Erro ao consultar KePlaca', [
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
    
    private function fazerRequisicao($url)
    {
        $ch = curl_init();
        
        $headers = [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
            'Accept-Language: pt-BR,pt;q=0.9,en;q=0.8',
            'Cache-Control: no-cache',
            'Connection: keep-alive',
            'Upgrade-Insecure-Requests: 1',
            'Sec-Fetch-Dest: document',
            'Sec-Fetch-Mode: navigate',
            'Sec-Fetch-Site: none',
            'Sec-Fetch-User: ?1',
        ];
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36',
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_ENCODING => '', // Remove encoding para evitar o erro
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_REFERER => 'https://www.google.com/',
            CURLOPT_COOKIEJAR => tempnam(sys_get_temp_dir(), 'cookies_'),
            CURLOPT_COOKIEFILE => tempnam(sys_get_temp_dir(), 'cookies_'),
            // Adiciona headers para bypass de proteção
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        ]);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        Log::info('Requisição KePlaca', [
            'url' => $url,
            'http_code' => $httpCode,
            'error' => $error,
            'html_length' => $html ? strlen($html) : 0,
        ]);
        
        
        // Se ainda retornar 403, tentar uma abordagem diferente
        if ($httpCode === 403) {
            return $this->fazerRequisicaoAlternativa($url);
        }
        
        return ($httpCode === 200 && $html) ? $html : false;
    }

private function fazerRequisicaoAlternativa($url)
{
    $ch = curl_init();
    
    // Headers mais realistas
    $headers = [
        'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
        'Accept-Language: pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7',
        'Cache-Control: max-age=0',
        'Connection: keep-alive',
        'Upgrade-Insecure-Requests: 1',
        'sec-ch-ua: "Google Chrome";v="119", "Chromium";v="119", "Not?A_Brand";v="24"',
        'sec-ch-ua-mobile: ?0',
        'sec-ch-ua-platform: "Windows"',
    ];
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => $this->getRandomUserAgent(),
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_ENCODING => '',
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_REFERER => 'https://www.google.com/',
        // Simular um navegador real
        CURLOPT_COOKIEJAR => tempnam(sys_get_temp_dir(), 'cookies_keplaca_'),
        CURLOPT_COOKIEFILE => tempnam(sys_get_temp_dir(), 'cookies_keplaca_'),
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    ]);
    
    $html = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    curl_close($ch);
    
    Log::info('Requisição Alternativa KePlaca', [
        'url' => $url,
        'http_code' => $httpCode,
        'html_length' => $html ? strlen($html) : 0,
    ]);
    
    return ($httpCode === 200 && $html) ? $html : false;
}

private function getRandomUserAgent()
{
    $userAgents = [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/118.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/119.0',
        'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36',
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
        
        // Dados da tabela FIPE
        $rows = $xpath->query("//table[@class='fipeTablePriceDetail']//tr");
        foreach ($rows as $row) {
            $cells = $xpath->query('./td', $row);
            if ($cells->length === 2) {
                $chave = trim(str_replace(':', '', $cells->item(0)->textContent));
                $valor = trim($cells->item(1)->textContent);
                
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