<?php

namespace App\Services;

use App\Services\Scrapers\FipeApiScrapper;
use App\Services\Scrapers\PlacaScrapperInterface;
use App\Services\Scrapers\PlacaIpvaScrapper;
use App\Services\Scrapers\KePlacaScrapper;
use App\Services\Scrapers\PlacaFipeScrapper;
use App\Services\Scrapers\WdApiScrapper;
use Illuminate\Support\Facades\Log;

class PlacaService
{
    private $scrapers = [];
    
    public function __construct()
    {
        // Registrar todas as fontes disponíveis (em ordem de prioridade)
        $this->scrapers = [
            new PlacaIpvaScrapper(),    // Fonte 1 - Mais completa
            new PlacaFipeScrapper(),    // Fonte 2 - Alternativa 1
            new KePlacaScrapper(),      // Fonte 3 - Alternativa 2
            new WdApiScrapper(),        // Fonte 4 - API (fallback)
            new FipeApiScrapper(),      // Fonte 5 - FIPE (fallback)
        ];
    }
    
    public function consultar(string $placa, ?string $fonte = null, bool $all = true): array
    {
        $placa = strtoupper(trim($placa));
        
        // Consulta em fonte específica
        if ($fonte) {
            return $this->consultarFonteEspecifica($placa, $fonte);
        }
        
        if($all) {
            return $this->consultarEmTodas($placa);
        }

        // Consulta em todas as fontes (fallback automático)
        return $this->consultarComFallback($placa);

    }

    private function processarInformacoesVeiculo(array &$resultado, array $consulta, string $fonte) {
        if (!isset($resultado['veiculo'])) {
            $resultado['veiculo'] = [];
        }
        
        if (isset($consulta['veiculo'])) {
            $veiculo = $consulta['veiculo'];
            
            // Informações básicas (prioridade: descrição completa > dados individuais)
            if (!isset($resultado['veiculo']['descricao']) && isset($veiculo['descricao'])) {
                $resultado['veiculo']['descricao'] = $veiculo['descricao'];
            }
            
            // Marca - Preferência: formato completo
            if (!isset($resultado['veiculo']['marca'])) {
                if (isset($veiculo['marca'])) {
                    $resultado['veiculo']['marca'] = $veiculo['marca'];
                }
            }
            
            // Modelo
            if (!isset($resultado['veiculo']['modelo']) && isset($veiculo['modelo'])) {
                $resultado['veiculo']['modelo'] = $veiculo['modelo'];
            }
            
            // Ano e Ano Modelo
            if (!isset($resultado['veiculo']['ano']) && isset($veiculo['ano'])) {
                $resultado['veiculo']['ano'] = $veiculo['ano'];
            }
            if (!isset($resultado['veiculo']['ano_modelo']) && isset($veiculo['ano_modelo'])) {
                $resultado['veiculo']['ano_modelo'] = $veiculo['ano_modelo'];
            }
            
            // Cor
            if (!isset($resultado['veiculo']['cor']) && isset($veiculo['cor'])) {
                $resultado['veiculo']['cor'] = $veiculo['cor'];
            }
            
            // Chassi
            if (!isset($resultado['veiculo']['chassi']) && isset($veiculo['chassi'])) {
                $resultado['veiculo']['chassi'] = $veiculo['chassi'];
            }
            
            // Localização
            if (!isset($resultado['veiculo']['uf']) && isset($veiculo['uf'])) {
                $resultado['veiculo']['uf'] = $veiculo['uf'];
            }
            if (!isset($resultado['veiculo']['municipio']) && isset($veiculo['municipio'])) {
                $resultado['veiculo']['municipio'] = $veiculo['municipio'];
            } elseif (!isset($resultado['veiculo']['municipio']) && isset($veiculo['munic_pio'])) {
                $resultado['veiculo']['municipio'] = $veiculo['munic_pio'];
            }
            
            // Combustível
            if (!isset($resultado['veiculo']['combustivel'])) {
                if (isset($veiculo['combustivel'])) {
                    $resultado['veiculo']['combustivel'] = $veiculo['combustivel'];
                } elseif (isset($veiculo['combust_vel'])) {
                    $resultado['veiculo']['combustivel'] = $veiculo['combust_vel'];
                }
            }
            
            // Tipo (apenas PlacaIPVA tem)
            if (!isset($resultado['veiculo']['tipo']) && isset($veiculo['tipo'])) {
                $resultado['veiculo']['tipo'] = $veiculo['tipo'];
            }
        }
    }

    private function processarInformacoesIpva(array &$resultado, array $consulta, string $fonte) {
        // Apenas PlacaIPVA tem informações completas de IPVA
        if ($fonte === "PlacaIPVA" && isset($consulta['ipva'])) {
            $resultado['ipva'] = $consulta['ipva'];
            
            // Adiciona o histórico se disponível
            if (isset($consulta['historico']) && is_array($consulta['historico'])) {
                $resultado['historico'] = $consulta['historico'];
            }
        }
    }

    private function processarHistorico(array &$resultado, array $consulta, string $fonte) {
        // PlacaIPVA e PlacaFipe têm histórico
        if (($fonte === "PlacaIPVA" || $fonte === "PlacaFipe") && isset($consulta['historico'])) {
            $resultado['historico'] = $consulta['historico'];
        }
    }


    private function consultarEmTodas(string $placa) {
        $resultado = [
            'sucesso' => false,
            'placa' => $placa,
            'veiculo' => null,
            'fipe' => null,
            'ipva' => null,
            'historico' => null,
            'placa_mercosul' => null,
            'fonte_utilizada' => [],
            'consultas_realizadas' => [],
            'fontes_consultadas' => []
        ];

        // Ordem de prioridade das fontes (exceto WdApi que será usada apenas como fallback)
        $fontesPrioritarias = ["PlacaIPVA", "PlacaFipe", "KePlaca", "FipeApi"];
        $consultasBemSucedidas = [];
        
        // Tenta cada fonte na ordem de prioridade
        foreach ($fontesPrioritarias as $fontePrioritaria) {
            foreach ($this->scrapers as $scraper) {
                if ($scraper->getNomeFonte() === $fontePrioritaria) {
                    try {
                        Log::info("Tentando consultar placa {$placa} na fonte: {$fontePrioritaria}");
                        $consulta = $scraper->consultar($placa);
                        
                        if ($consulta['sucesso'] ?? false) {
                            $resultado['consultas_realizadas'][$fontePrioritaria] = 'sucesso';
                            $resultado['fontes_consultadas'][] = $fontePrioritaria;
                            $consultasBemSucedidas[] = $fontePrioritaria;
                            
                            // Primeira fonte bem sucedida define a fonte principal
                            if (empty($resultado['fonte_utilizada'])) {
                                $resultado['fonte_utilizada'] = $fontePrioritaria;
                                $resultado['sucesso'] = true;
                            }
                            
                            // Processa informações de todas as fontes bem sucedidas
                            $this->processarInformacoesVeiculo($resultado, $consulta, $fontePrioritaria);
                            $this->processarInformacoesFipe($resultado, $consulta, $fontePrioritaria);
                            $this->processarInformacoesIpva($resultado, $consulta, $fontePrioritaria);
                            $this->processarHistorico($resultado, $consulta, $fontePrioritaria);
                            
                            // Processa placa mercosul
                            if (isset($consulta['placa_mercosul']) && !empty($consulta['placa_mercosul'])) {
                                if (!isset($resultado['placa_mercosul']) || $resultado['placa_mercosul'] === null) {
                                    $resultado['placa_mercosul'] = $consulta['placa_mercosul'];
                                }
                            }
                            
                            // Log do que foi encontrado
                            Log::info("Fonte {$fontePrioritaria} retornou dados para placa {$placa}");
                            
                        } else {
                            $resultado['consultas_realizadas'][$fontePrioritaria] = 'falha';
                            Log::warning("Consulta na fonte {$fontePrioritaria} falhou para placa {$placa}");
                        }
                    } catch (\Exception $e) {
                        $resultado['consultas_realizadas'][$fontePrioritaria] = 'erro';
                        Log::error("Erro na consulta {$fontePrioritaria}: " . $e->getMessage());
                    }
                    break;
                }
            }
            
            // Pequena pausa entre consultas para evitar bloqueio
            usleep(100000); // 0.1 segundo
        }
        
        // Se não obteve sucesso nas fontes prioritárias, tenta WdApi como fallback
        if (empty($consultasBemSucedidas)) {
            foreach ($this->scrapers as $scraper) {
                if ($scraper->getNomeFonte() === "WdApi") {
                    try {
                        Log::warning("Tentando WdApi como fallback para placa {$placa}");
                        $consulta = $scraper->consultar($placa);
                        
                        if ($consulta['sucesso'] ?? false) {
                            $resultado['consultas_realizadas']['WdApi'] = 'sucesso';
                            $resultado['fontes_consultadas'][] = 'WdApi';
                            $resultado['fonte_utilizada'] = 'WdApi';
                            $resultado['sucesso'] = true;
                            
                            // Processa apenas informações essenciais do WdApi
                            $this->processarInformacoesVeiculo($resultado, $consulta, 'WdApi');
                            $this->processarInformacoesFipe($resultado, $consulta, 'WdApi');
                            
                            // WdApi não tem IPVA, mas pode ter placa mercosul
                            if (isset($consulta['placa_mercosul']) && !empty($consulta['placa_mercosul'])) {
                                $resultado['placa_mercosul'] = $consulta['placa_mercosul'];
                            }
                            if (isset($consulta['placa_antiga']) && !empty($consulta['placa_antiga'])) {
                                $resultado['placa_antiga'] = $consulta['placa_antiga'];
                            }
                            
                            Log::info("Fallback WdApi retornou dados para placa {$placa}");
                        }
                    } catch (\Exception $e) {
                        $resultado['consultas_realizadas']['WdApi'] = 'erro';
                        Log::error("Erro na consulta WdApi: " . $e->getMessage());
                    }
                    break;
                }
            }
        }
        
        // Adiciona contagem de fontes bem sucedidas
        $resultado['total_fontes_sucesso'] = count($consultasBemSucedidas);
        $resultado['fontes_sucesso'] = $consultasBemSucedidas;
        
        return $resultado;
    }

    private function normalizarValorFipe(string $valorStr): float {
        // Remove "R$", pontos e vírgulas
        $valorNormalizado = preg_replace('/[^\d,]/', '', $valorStr);
        $valorNormalizado = str_replace(',', '.', str_replace('.', '', $valorNormalizado));
        return (float) $valorNormalizado;
    }

    // Atualize a função processarInformacoesFipe para melhor priorização
    private function processarInformacoesFipe(array &$resultado, array $consulta, string $fonte) {
        if (!isset($resultado['fipe'])) {
            $resultado['fipe'] = [];
        }
        
        // Marca qual fonte contribuiu com os dados FIPE
        if (!isset($resultado['fipe']['fontes'])) {
            $resultado['fipe']['fontes'] = [];
        }
        $resultado['fipe']['fontes'][] = $fonte;
        
        if (isset($consulta['fipe'])) {
            $fipe = $consulta['fipe'];
            
            // Código FIPE - Prioridade: FipeApi > PlacaFipe > KePlaca > WdApi > PlacaIPVA
            if (isset($fipe['codigo'])) {
                $prioridadeCodigo = [
                    'FipeApi' => 1,
                    'PlacaFipe' => 2, 
                    'KePlaca' => 3,
                    'WdApi' => 4,
                    'PlacaIPVA' => 5
                ];
                
                $prioridadeAtual = $prioridadeCodigo[$fonte] ?? 99;
                $prioridadeExistente = isset($resultado['fipe']['codigo_fonte']) 
                    ? ($prioridadeCodigo[$resultado['fipe']['codigo_fonte']] ?? 99) 
                    : 99;
                
                if (!isset($resultado['fipe']['codigo']) || $prioridadeAtual < $prioridadeExistente) {
                    $resultado['fipe']['codigo'] = $fipe['codigo'];
                    $resultado['fipe']['codigo_fonte'] = $fonte;
                }
            }
            
            // Valor FIPE - Prioriza pelo mês mais recente
            if (isset($fipe['valor'])) {
                $valorNormalizado = $this->normalizarValorFipe($fipe['valor']);
                $mesReferencia = $this->extrairMesReferencia($fipe);
                
                if (!isset($resultado['fipe']['valor']) || $this->isValorMaisRecente($fonte, $mesReferencia, $resultado['fipe'])) {
                    $resultado['fipe']['valor'] = $fipe['valor'];
                    $resultado['fipe']['valor_normalizado'] = $valorNormalizado;
                    $resultado['fipe']['valor_fonte'] = $fonte;
                    $resultado['fipe']['mes_referencia'] = $mesReferencia;
                }
            }
            
            // Modelo FIPE - Complementa se não tiver
            if (!isset($resultado['fipe']['modelo']) && isset($fipe['modelo'])) {
                $resultado['fipe']['modelo'] = $fipe['modelo'];
                $resultado['fipe']['modelo_fonte'] = $fonte;
            }
            
            // Complementa outras informações se faltando
            if (!isset($resultado['fipe']['combustivel']) && isset($fipe['combustivel'])) {
                $resultado['fipe']['combustivel'] = $fipe['combustivel'];
            }
            
            if (!isset($resultado['fipe']['ano_modelo']) && isset($fipe['ano_modelo'])) {
                $resultado['fipe']['ano_modelo'] = $fipe['ano_modelo'];
            }
        }
    }

    private function extrairMesReferencia(array $fipe): ?string {
        if (isset($fipe['mes_referencia'])) {
            return $fipe['mes_referencia'];
        }
        
        // Tenta inferir pela fonte
        if (isset($fipe['fonte'])) {
            switch($fipe['fonte']) {
                case 'FipeApi':
                    return 'dezembro de 2025';
                case 'WdApi':
                    return 'novembro de 2025';
                default:
                    return 'data não especificada';
            }
        }
        
        return null;
    }

    private function isValorMaisRecente(string $fonte, ?string $mesReferencia, array $fipeAtual): bool {
        // Mapeamento de meses para comparação
        $meses = [
            'janeiro' => 1, 'fevereiro' => 2, 'março' => 3, 'abril' => 4,
            'maio' => 5, 'junho' => 6, 'julho' => 7, 'agosto' => 8,
            'setembro' => 9, 'outubro' => 10, 'novembro' => 11, 'dezembro' => 12
        ];
        
        // Se tem mês de referência, compara por data
        if ($mesReferencia && isset($fipeAtual['mes_referencia'])) {
            preg_match('/(\w+)\s+de\s+(\d{4})/', $mesReferencia, $matchesNovo);
            preg_match('/(\w+)\s+de\s+(\d{4})/', $fipeAtual['mes_referencia'], $matchesAtual);
            
            if (count($matchesNovo) === 3 && count($matchesAtual) === 3) {
                $mesNovo = strtolower($matchesNovo[1]);
                $anoNovo = (int)$matchesNovo[2];
                $mesAtual = strtolower($matchesAtual[1]);
                $anoAtual = (int)$matchesAtual[2];
                
                if ($anoNovo > $anoAtual) return true;
                if ($anoNovo === $anoAtual && ($meses[$mesNovo] ?? 0) > ($meses[$mesAtual] ?? 0)) return true;
            }
        }
        
        // Fallback: ordem de preferência por fonte
        $preferenciaFontes = [
            "FipeApi" => 1, // Mais atual
            "WdApi" => 2,
            "PlacaIPVA" => 3,
            "PlacaFipe" => 4,
            "KePlaca" => 5
        ];
        
        $prioridadeAtual = $preferenciaFontes[$fonte] ?? 99;
        $prioridadeExistente = isset($fipeAtual['valor_fonte']) 
            ? ($preferenciaFontes[$fipeAtual['valor_fonte']] ?? 99) 
            : 99;
        
        return $prioridadeAtual < $prioridadeExistente;
    }
    
    private function consultarFonteEspecifica(string $placa, string $fonte): array
    {
        foreach ($this->scrapers as $scrapper) {
            if ($scrapper->getNomeFonte() === $fonte) {
                Log::info("Consultando placa {$placa} na fonte específica: {$fonte}");
                $resultado = $scrapper->consultar($placa);
                $resultado['fonte_utilizada'] = $fonte;
                return $resultado;
            }
        }
        
        return [
            'sucesso' => false,
            'erro' => "Fonte '{$fonte}' não encontrada"
        ];
    }
    
    private function consultarComFallback(string $placa): array
    {
        $resultados = [];
        $primeiroSucesso = null;
        
        foreach ($this->scrapers as $scrapper) {
            $fonte = $scrapper->getNomeFonte();
            
            Log::info("Tentando consultar placa {$placa} na fonte: {$fonte}");
            
            $resultado = $scrapper->consultar($placa);
            $resultado['fonte'] = $fonte;
            $resultados[$fonte] = $resultado;
            
            // Se for bem sucedido e for o primeiro, retorna imediatamente
            if ($resultado['sucesso'] && $primeiroSucesso === null) {
                $primeiroSucesso = $resultado;
                $primeiroSucesso['fonte_principal'] = $fonte;
                $primeiroSucesso['fontes_alternativas_consultadas'] = array_slice(array_keys($resultados), 0, -1);
                
                Log::info("Consulta bem sucedida na fonte: {$fonte}");
                
                // Se for a API WDAPI, não precisa continuar (é a última opção)
                if ($fonte === 'WdApi') {
                    break;
                }
                
                // Para outras fontes, podemos continuar coletando dados adicionais
                continue;
            }
        }
        
        if ($primeiroSucesso) {
            return $primeiroSucesso;
        }
        
        // Se nenhuma fonte retornou sucesso
        return $this->consolidarErros($resultados, $placa);
    }
    
    private function consolidarErros(array $resultados, string $placa): array
    {
        $erros = [];
        foreach ($resultados as $fonte => $resultado) {
            if (isset($resultado['erro'])) {
                $erros[$fonte] = $resultado['erro'];
            }
        }
        
        return [
            'sucesso' => false,
            'placa' => $placa,
            'erro' => 'Nenhuma fonte retornou dados válidos',
            'erros_detalhados' => $erros,
            'fontes_consultadas' => array_keys($resultados),
            'consulta_realizada_em' => now()->toISOString()
        ];
    }
    
    public function getFontesDisponiveis(): array
    {
        return array_map(function($scrapper) {
            return [
                'nome' => $scrapper->getNomeFonte(),
                'url' => $scrapper->getBaseUrl(),
                'tipo' => $this->getTipoFonte($scrapper)
            ];
        }, $this->scrapers);
    }
    
    private function getTipoFonte(PlacaScrapperInterface $scrapper): string
    {
        $nome = $scrapper->getNomeFonte();
        
        if ($nome === 'WdApi') {
            return 'api';
        }
        
        return 'scraping';
    }
    
    /**
     * Verificar saldo da API WDAPI
     */
    public function verificarSaldoApi(): array
    {
        foreach ($this->scrapers as $scrapper) {
            if ($scrapper instanceof WdApiScrapper) {
                return $scrapper->verificarSaldo();
            }
        }
        
        return [
            'sucesso' => false,
            'erro' => 'API WDAPI não configurada'
        ];
    }
}