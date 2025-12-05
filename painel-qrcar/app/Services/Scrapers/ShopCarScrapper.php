<?php

namespace App\Services\Scrapers;

use GuzzleHttp\Client;
use DOMDocument;
use DOMXPath;

class ShopCarScrapper 
{
    private $cliente;
    private $nomeFonte = "ShopCar";

    public function __construct()
    {
        $this->cliente = new Client([
            'base_uri' => "https://www.shopcar.com.br/fichatecnica.php",
            'timeout' => 30.0,
            'connect_timeout' => 10.0,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36',
                'Accept'     => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'
            ]
        ]);
    }

    public function consultar($id)
    {
        try {
            $response = $this->cliente->get("", [
                'query' => [
                    'id' => $id
                ]
            ]);

            $html = $response->getBody()->getContents();


            return $html; 
        } catch (\Exception $e) {
            return [
                'erro' => true,
                'mensagem' => $e->getMessage()
            ];
        }
    }

    public function vincular($marca = 1, $pagina = 1)
    {
         try {
            $cliente = new Client([
                'timeout' => 30.0,
                'connect_timeout' => 10.0,
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36',
                    'Accept'     => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'
                ]
            ]);

            $response = $cliente->get("https://www.shopcar.com.br/fichatecnica.php?marca={$marca}&modelo=&pag={$pagina}");

            $html = $response->getBody()->getContents();

            $resultado = $this->buscarMasrcasEModelos($html);

            return $html; 
        } catch (\Exception $e) {
            return [
                'erro' => true,
                'mensagem' => $e->getMessage()
            ];
        }
    }

    private function buscarMasrcasEModelos($html) 
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        
    }


    /**
     * Método principal para parsear o HTML
     */
    private function parseHTML($html)
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        
        $dados['fonte'] = $this->nomeFonte;
        $dados['titulo'] = $this->extrairTitulo($xpath);
        $dados['motorizacao'] = $this->extrairMotorizacao($xpath);
        $dados['desempenho'] = $this->extrairDesempenho($xpath);
        $dados['suspensao_freio_roda'] = $this->extrairSuspensaoFreioRoda($xpath);
        $dados['dimensoes'] = $this->extrairDimensoes($xpath);
        
        return $dados;
    }

    /**
     * Extrair título do veículo
     */
    private function extrairTitulo(DOMXPath $xpath): ?string
    {
        try {
            $titulo = $xpath->query("//div[contains(@class, 'img-principal')]//span[contains(@class, 'titulo')]");
            
            if ($titulo->length > 0) {
                return trim($titulo->item(0)->textContent);
            }
            
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Extrair dados de motorização
     */
    private function extrairMotorizacao(DOMXPath $xpath): array
    {
        $motorizacao = [];
        
        try {
            $tabela = $xpath->query("//li[contains(@class, 'motor')]//table[contains(@class, 't1')]//tr");
            
            if ($tabela->length > 0) {
                foreach ($tabela as $linha) {
                    $colunas = $xpath->query(".//td", $linha);
                    
                    if ($colunas->length === 2) {
                        $chave = trim($colunas->item(0)->textContent);
                        $valor = trim($colunas->item(1)->textContent);
                        
                        // Pular o cabeçalho "MOTORIZAÇÃO"
                        if ($chave === 'MOTORIZAÇÃO') {
                            continue;
                        }
                        
                        if (!empty($chave) && !empty($valor)) {
                            // Normalizar nomes das chaves
                            $chaveNormalizada = $this->normalizarChave($chave);
                            $motorizacao[$chaveNormalizada] = $valor;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Silenciar erro
        }
        
        return $motorizacao;
    }

    /**
     * Extrair dados de desempenho
     */
    private function extrairDesempenho(DOMXPath $xpath): array
    {
        $desempenho = [];
        $capturando = false;
        
        try {
            $tabela = $xpath->query("//li[contains(@class, 'desempenho-rodas')]//table[contains(@class, 't1')]//tr");
            
            if ($tabela->length > 0) {
                foreach ($tabela as $linha) {
                    // Verificar se esta linha é um cabeçalho (tem td com classe "titulo")
                    $tdTitulo = $xpath->query(".//td[contains(@class, 'titulo')]", $linha);
                    
                    if ($tdTitulo->length > 0) {
                        $textoTitulo = trim($tdTitulo->item(0)->textContent);
                        
                        if ($textoTitulo === 'DESEMPENHO') {
                            $capturando = true;
                            continue;
                        }
                        
                        if (strpos($textoTitulo, 'SUSPENSÃO') !== false) {
                            $capturando = false;
                            break;
                        }
                    }
                    
                    // Se não é cabeçalho, processar dados normais
                    $colunas = $xpath->query(".//td[not(contains(@class, 'titulo'))]", $linha);
                    
                    if ($colunas->length === 2) {
                        $chave = trim($colunas->item(0)->textContent);
                        $valor = trim($colunas->item(1)->textContent);
                        
                        if ($capturando && !empty($chave) && !empty($valor)) {
                            $chaveNormalizada = $this->normalizarChave($chave);
                            $desempenho[$chaveNormalizada] = $valor;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Silenciar erro
        }
        
        return $desempenho;
    }

    /**
     * Extrair dados de suspensão, freio e roda
     */
    private function extrairSuspensaoFreioRoda(DOMXPath $xpath): array
    {
        $dados = [];
        $capturando = false;
        
        try {
            $tabela = $xpath->query("//li[contains(@class, 'desempenho-rodas')]//table[contains(@class, 't1')]//tr");
            
            if ($tabela->length > 0) {
                foreach ($tabela as $linha) {
                    // Primeiro verificar se é um cabeçalho (tem td com classe "titulo")
                    $tdTitulo = $xpath->query(".//td[contains(@class, 'titulo')]", $linha);
                    
                    if ($tdTitulo->length > 0) {
                        $textoTitulo = trim($tdTitulo->item(0)->textContent);
                        
                        // Verificar se é o cabeçalho de suspensão
                        if (strpos($textoTitulo, 'SUSPENSÃO') !== false) {
                            $capturando = true;
                            continue; // Pular o cabeçalho
                        }
                    }
                    
                    // Agora processar apenas linhas que NÃO são cabeçalhos
                    // Selecionar td que NÃO tem classe "titulo"
                    $colunas = $xpath->query(".//td[not(contains(@class, 'titulo'))]", $linha);
                    
                    if ($colunas->length === 2 && $capturando) {
                        $chave = trim($colunas->item(0)->textContent);
                        $valor = trim($colunas->item(1)->textContent);
                        
                        if (!empty($chave) && !empty($valor)) {
                            $chaveNormalizada = $this->normalizarChave($chave);
                            $dados[$chaveNormalizada] = $valor;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Silenciar erro
        }
        
        return $dados;
    }

    /**
     * Extrair dados de dimensões
     */
    private function extrairDimensoes(DOMXPath $xpath): array
    {
        $dimensoes = [];
        
        try {
            $icones = $xpath->query("//li[contains(@class, 'dimensoes')]//div[contains(@class, 'icone')]");
            
            if ($icones->length > 0) {
                foreach ($icones as $icone) {
                    $classes = $icone->getAttribute('class');
                    
                    // Extrair o tipo do ícone (comprimento, eixo, etc)
                    if (preg_match('/icone\s+(\w+)/', $classes, $matches)) {
                        $tipo = $matches[1];
                        
                        // Extrair texto do span info
                        $span = $xpath->query(".//span[contains(@class, 'info')]", $icone);
                        if ($span->length > 0) {
                            $texto = trim($span->item(0)->textContent);
                            

                            // Extrair valor numérico e unidade
                            if (preg_match('/(\d+(?:\.\d+)?)\s*(mm|Kg|L)/', $texto, $valores)) {
                                $valor = $valores[1];
                                $unidade = $valores[2];
                                
                                // Mapear para nomes mais claros
                                $mapeamento = [
                                    'comprimento' => 'comprimento_mm',
                                    'eixo' => 'entre_eixos_mm',
                                    'altura' => 'altura_mm',
                                    'largura' => 'largura_mm',
                                    'peso' => 'peso_bruto_kg',
                                    'volbancos' => 'volume_atras_banco_l',
                                    'cacamba' => 'volume_cacamba_l',
                                    'tanque' => 'capacidade_tanque_l',
                                ];
                                
                                if (isset($mapeamento[$tipo])) {
                                    $dimensoes[$mapeamento[$tipo]] = $valor . ' ' . $unidade;
                                }
                            } elseif ($tipo === 'portasocupantes') {
                                // Tratamento especial para portas/ocupantes
                                if (preg_match('/(\d+)\s*PORTAS.*?(\d+)\s*OCUPANTES/', $texto, $matches)) {
                                    $dimensoes['portas'] = $matches[1];
                                    $dimensoes['ocupantes'] = $matches[2];
                                }
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
        }
        
        return $dimensoes;
    }

    /**
     * Normalizar nomes das chaves
     */
    private function normalizarChave(string $chave): string
    {
        // Converter para minúsculas e substituir caracteres especiais
        $chave = strtolower($chave);
        
        
        // Mapeamento de traduções específicas
        $mapeamento = [
            'motorização' => 'motorizacao',
            'potência_cv' => 'potencia_cv',
            'potencia_cv' => 'potencia_cv',
            'cilindradas_cm3' => 'cilindrada_cm3',
            'cilindrada_cm3' => 'cilindrada_cm3',
            'torque_kgfm' => 'torque_kgfm',
            'torque_kgm' => 'torque_kgfm',
            'velocidade_máx_kmh' => 'velocidade_max_kmh',
            'velocidade_max_kmh' => 'velocidade_max_kmh',
            'tempo_0_100kmh' => 'tempo_0_100_kmh_s',
            'consumo_cidade_kml' => 'consumo_cidade_kml',
            'consumo_estrada_kml' => 'consumo_estrada_kml',
            'suspensão_dianteira' => 'suspensao_dianteira',
            'suspensao_dianteira' => 'suspensao_dianteira',
            'suspensão_traseira' => 'suspensao_traseira',
            'suspensao_traseira' => 'suspensao_traseira',
            'freio_dianteiro' => 'freio_dianteiro',
            'freio_traseiro' => 'freio_traseiro',
        ];
        
        return $mapeamento[$chave] ?? $chave;
    }

    /**
     * Método completo para consultar e extrair informações
     */
    public function consultarCompleto($id): array
    {
        try {
            $html = $this->consultar($id);
            
            if (is_array($html) && isset($html['erro'])) {
                return $html; 
            }
            
            return $this->parseHTML($html);
            
        } catch (\Exception $e) {
            return [
                'erro' => true,
                'mensagem' => $e->getMessage(),
                'fonte' => $this->nomeFonte
            ];
        }
    }
}