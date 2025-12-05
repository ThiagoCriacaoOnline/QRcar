<?php

namespace App\Services\Scrapers;

use DOMDocument;
use DOMXPath;
use GuzzleHttp\Client;

class MotosBlogScrapper
{
    private $cliente;

    public function __construct(private $inicio = 0, private $fim = null)
    {
        $this->cliente = new Client([
            'timeout' => 300.0,
            'connect_timeout' => 30.0,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36',
                'Accept'     => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'
            ]
        ]);
    }

    public function consultarMarcas()
    {
        try {
            $response = $this->cliente->get("https://fichatecnica.motosblog.com.br/Marca");

            $html = $response->getBody()->getContents();

            return $html; 
        } catch (\Exception $e) {
            return [
                'erro' => true,
                'mensagem' => $e->getMessage()
            ];
        }
    }

    public function parseHTMLMarcas($html)
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        
        $dados['marcas'] = $this->extrairMarcasComLinks($xpath);
        
        return $dados;
    }

    private function extrairMarcasComLinks(DOMXPath $xpath)
    {
        try {
            $marcas = [];
            
            // Encontrar todos os elementos li dentro do ul com classe 'rig columns-3'
            $itens = $xpath->query("//ul[contains(@class, 'rig columns-3')]/li");
            
            if ($itens->length > 0) {
                foreach ($itens as $key => $item) {
                    if($key >= $this->inicio && $this->fim >= $key) {
                        // Extrair o link
                        $link = $xpath->query(".//a/@href", $item);
                        // Extrair o nome da marca (dentro do p com classe gridlink)
                        $titulo = $xpath->query(".//p[contains(@class, 'gridlink')]", $item);
                        
                        if ($link->length > 0 && $titulo->length > 0) {
                            $marcas[] = [
                                'titulo' => trim($titulo->item(0)->textContent),
                                'link' => trim($link->item(0)->textContent),
                                'modelos' => $this->extrairModelosComLinks(trim($link->item(0)->textContent))
                            ];
                        }
                    }
                }
                
                return $marcas;
            }
            
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function extrairModelosComLinks($url)
    {
        try {
            $response = $this->cliente->get($url);

            $html = $response->getBody()->getContents();

            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new DOMXPath($dom);
            
            try {
                $modelos = [];
                
                // Encontrar todos os elementos li dentro do ul com classe 'rig columns-2'
                $itens = $xpath->query("//ul[contains(@class, 'rig columns-2')]/li");
                
                if ($itens->length > 0) {
                    foreach ($itens as $item) {
                        // Extrair o link
                        $link = $xpath->query(".//a/@href", $item);
                        // Extrair o nome da marca (dentro do p com classe gridlink)
                        $titulo = $xpath->query(".//p[contains(@class, 'gridlink')]", $item);
                        
                        if ($link->length > 0 && $titulo->length > 0) {
                            $modelos[] = [
                                'titulo' => trim($titulo->item(0)->textContent),
                                'link' => trim($link->item(0)->textContent),
                                'fichaTecnica' => $this->extrairFichaTecnica(trim($link->item(0)->textContent))
                            ];
                        }
                    }
                    
                    return $modelos;
                }
                
                return null;
            } catch (\Exception $e) {
                return null;
            }
            
        } catch (\Exception $e) {
            return [
                'erro' => true,
                'mensagem' => $e->getMessage()
            ];
        }
    }

    private function extrairFichaTecnica($url)
    {
        try {
            $response = $this->cliente->get($url);
            $html = $response->getBody()->getContents();

            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new DOMXPath($dom);
            
            $fichaTecnica = [];
            $categoriaAtual = '';
            
            // Encontrar todas as linhas da tabela
            $linhas = $xpath->query("//table[contains(@class, 'gridfichatecnica')]//tr");
            
            if ($linhas->length > 0) {
                foreach ($linhas as $linha) {
                    // Verificar se é um cabeçalho de categoria (th com colspan)
                    $cabecalho = $xpath->query(".//th[@colspan='2']", $linha);
                    
                    if ($cabecalho->length > 0) {
                        // É uma nova categoria
                        $textoCabecalho = trim($cabecalho->item(0)->textContent);
                        
                        // Remover o " - Atualizado em..." dos preços
                        $categoriaAtual = preg_replace('/\s*-\s*Atualizado em.*$/', '', $textoCabecalho);
                        $fichaTecnica[$categoriaAtual] = [];
                    } else {
                        // É uma linha de propriedade
                        $nomePropriedade = $xpath->query(".//td[contains(@class, 'nomepropriedade')]", $linha);
                        $valorPropriedade = $xpath->query(".//td[not(contains(@class, 'nomepropriedade'))]", $linha);
                        
                        if ($nomePropriedade->length > 0 && $valorPropriedade->length > 0) {
                            $nome = trim($nomePropriedade->item(0)->textContent);
                            $valor = trim($valorPropriedade->item(0)->textContent);
                            
                            // Verificar se tem link (para os preços de seguro)
                            $link = $xpath->query(".//td[not(contains(@class, 'nomepropriedade'))]//a/@href", $linha);
                            if ($link->length > 0) {
                                $valor = [
                                    'valor' => $valor,
                                    'link' => trim($link->item(0)->textContent)
                                ];
                            }
                            
                            // Se não temos categoria atual, usar "Geral"
                            if (empty($categoriaAtual)) {
                                $categoriaAtual = "Geral";
                                $fichaTecnica[$categoriaAtual] = [];
                            }
                            
                            $fichaTecnica[$categoriaAtual][$nome] = $valor;
                        }
                    }
                }
                
                return $fichaTecnica;
            }
            
            return null;
        } catch (\Exception $e) {
            return [
                'erro' => true,
                'mensagem' => $e->getMessage()
            ];
        }
    }
}