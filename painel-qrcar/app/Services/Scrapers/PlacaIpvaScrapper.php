<?php

namespace App\Services\Scrapers;

use Exception;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Log;

class PlacaIpvaScrapper implements PlacaScrapperInterface
{
    private $baseUrl = "http://localhost:3001/scrape?url=https://placaipva.com.br/placa/";
    private $nomeFonte = "PlacaIPVA";
    
    public function consultar(string $placa): array
    {
        // Garantir que a placa está em maiúsculas
        $placa = strtoupper(trim($placa));
        
        // Validar formato da placa
        if (!$this->validarPlaca($placa)) {
            return [
                'sucesso' => false,
                'erro' => 'Formato de placa inválido. Use: ABC1234 ou ABC1D23'
            ];
        }
        
        $url = $this->baseUrl . $placa;
        
        try {
            // Fazer a requisição HTTP
            $html = $this->fazerRequisicao($url);
            
            if (!$html) {
                return [
                    'sucesso' => false,
                    'erro' => 'Não foi possível acessar o site ou placa não encontrada'
                ];
            }
            
            // Parse do HTML
            $dados = $this->parseHTML($html, $placa);
            $dados['sucesso'] = true;
            $dados['placa'] = $placa;
            $dados['url_consulta'] = $url;
            $dados['fonte'] = $this->nomeFonte;
            $dados['consulta_realizada_em'] = now()->toISOString();
            
            return $dados;
            
        } catch (Exception $e) {
            Log::error('Erro ao consultar IPVA', [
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
        // Validar formato antigo (ABC1234) ou Mercosul (ABC1D23)
        return preg_match('/^[A-Z]{3}[0-9][0-9A-Z][0-9]{2}$/', $placa);
    }
    
    private function fazerRequisicao($url)
    {
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_ENCODING => 'gzip, deflate'
        ]);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200 || !$html) {
            return false;
        }
        
        return $html;
    }
    
    private function parseHTML($html, $placa)
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        
        $dados = [];
        
        // Verificar se o veículo é isento
        $dados['isento'] = $this->verificarIsencao($xpath);
        
        // Informações básicas do veículo
        $dados['veiculo'] = $this->extrairInfoVeiculo($xpath);
        
        // Dados da Tabela FIPE
        $dados['fipe'] = $this->extrairTabelaFIPE($xpath);
        
        // Informações de IPVA
        $dados['ipva'] = $dados['isento'] 
            ? $this->extrairIPVAIsento($xpath) 
            : $this->extrairIPVANormal($xpath);
        
        // Histórico de IPVA
        $dados['historico'] = $this->extrairHistoricoIPVA($xpath);
        
        // Placa Mercosul
        $dados['placa_mercosul'] = $this->extrairPlacaMercosul($xpath);
        
        // Estados com isenção (apenas para veículos isentos)
        if ($dados['isento']) {
            $dados['estados_isencao'] = $this->extrairEstadosIsencao($xpath);
        }
        
        return $dados;
    }
    
    private function verificarIsencao($xpath)
    {
        $isentoText = $xpath->query("//p[contains(., 'está isento')]");
        return $isentoText->length > 0;
    }
    
    private function extrairInfoVeiculo($xpath)
    {
        $info = [];
        
        // Tipo de veículo (moto/carro)
        $tipoNode = $xpath->query("//h2[contains(., 'Informações da') or contains(., 'Informações do')]");
        if ($tipoNode->length > 0) {
            $texto = $tipoNode->item(0)->textContent;
            $info['tipo'] = strpos($texto, 'moto') !== false ? 'Moto' : 'Carro';
        }
        
        // Descrição do veículo
        $descNode = $xpath->query("//p[contains(., 'A placa')]");
        if ($descNode->length > 0) {
            $info['descricao'] = trim($descNode->item(0)->textContent);
        }
        
        // Quantidade de veículos similares
        $quantNode = $xpath->query("//p[contains(., 'foram registrad')]");
        if ($quantNode->length > 0) {
            preg_match('/\d+[\d.]*\d+/', $quantNode->item(0)->textContent, $matches);
            $info['quantidade_similares'] = $matches[0] ?? null;
        }
        
        return $info;
    }
    
    private function extrairTabelaFIPE($xpath)
    {
        $fipe = [];
        
        $rows = $xpath->query("//table[@class='fipeTablePriceDetail']//tr");
        
        foreach ($rows as $row) {
            $cells = $xpath->query('./td', $row);
            if ($cells->length === 2) {
                $chave = trim(str_replace(':', '', $cells->item(0)->textContent));
                $valor = trim($cells->item(1)->textContent);
                
                $fipe[$this->normalizarChave($chave)] = $valor;
            }
        }
        
        return $fipe;
    }
    
    private function extrairIPVANormal($xpath)
    {
        $ipva = [];
        
        // Estado atual
        $estadoNode = $xpath->query("//h3/b");
        if ($estadoNode->length > 0) {
            $ipva['estado_atual'] = trim($estadoNode->item(0)->textContent);
        }
        
        // Valores do IPVA
        $valoresTable = $xpath->query("//div[@class='divTable']/table[1]//tr");
        foreach ($valoresTable as $row) {
            $cells = $xpath->query('./td', $row);
            if ($cells->length === 2) {
                $chave = trim(str_replace(':', '', $cells->item(0)->textContent));
                $valor = trim($cells->item(1)->textContent);
                
                if (strpos($chave, 'Valor Venal') !== false) {
                    $ipva['valor_venal'] = $valor;
                } elseif (strpos($chave, 'Aliquota') !== false) {
                    $ipva['aliquota'] = $valor;
                } elseif (strpos($chave, 'Valor IPVA') !== false) {
                    $ipva['valor_ipva'] = $valor;
                } elseif (strpos($chave, 'Valor à vista') !== false) {
                    $ipva['valor_a_vista'] = $valor;
                }
            }
        }
        
        // Parcelas
        $parcelasTable = $xpath->query("//div[@class='divTable']/table[2]//tr");
        $ipva['parcelas'] = [];
        foreach ($parcelasTable as $row) {
            $cells = $xpath->query('./td', $row);
            if ($cells->length === 2) {
                $parcela = trim($cells->item(0)->textContent);
                $data = trim($cells->item(1)->textContent);
                $ipva['parcelas'][] = [
                    'parcela' => $parcela,
                    'data_vencimento' => $data
                ];
            }
        }
        
        // Comparação entre estados
        $ipva['comparacao_estados'] = $this->extrairComparacaoEstados($xpath);
        
        return $ipva;
    }
    
    private function extrairIPVAIsento($xpath)
    {
        $ipva = [];
        
        $ipva['isento'] = true;
        
        // Motivo da isenção
        $motivoNode = $xpath->query("//p[contains(., 'está isento')]");
        if ($motivoNode->length > 0) {
            $texto = $motivoNode->item(0)->textContent;
            preg_match('/porque é um (.+)\./', $texto, $matches);
            $ipva['motivo_isencao'] = $matches[1] ?? trim($texto);
        }
        
        // Comparação entre estados (para referência)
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
            
            // Verificar se é a tabela de comparação (tem coluna Estado)
            if (in_array('Estado', $headerTexts) && !in_array('Motivo Isenção', $headerTexts)) {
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
    
    private function extrairEstadosIsencao($xpath)
    {
        $estadosIsencao = [];
        
        $tables = $xpath->query("//table[@class='placa-ipva']");
        
        foreach ($tables as $table) {
            $headers = $xpath->query('./tr[1]/td', $table);
            $headerTexts = [];
            foreach ($headers as $header) {
                $headerTexts[] = trim($header->textContent);
            }
            
            // Verificar se é a tabela de isenção
            if (in_array('Motivo Isenção', $headerTexts)) {
                $rows = $xpath->query('./tr[position() > 1]', $table);
                
                foreach ($rows as $row) {
                    $cells = $xpath->query('./td', $row);
                    if ($cells->length === 2) {
                        $estado = trim($cells->item(0)->textContent);
                        $motivo = trim($cells->item(1)->textContent);
                        $estadosIsencao[] = [
                            'estado' => $estado,
                            'motivo' => $motivo
                        ];
                    }
                }
                break;
            }
        }
        
        return $estadosIsencao;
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