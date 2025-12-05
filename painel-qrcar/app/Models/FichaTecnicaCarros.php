<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FichaTecnicaCarros extends Model
{
    protected $table = "ficha_tecnica_carros";

    protected $fillable = [
        // Informações básicas
        'fonte',
        'titulo',
        'foto_principal',
        'url_fonte',
        'id_fonte',
        
        // Motorização
        'motorizacao',
        'tipo_motor',
        'valvulas',
        'alimentacao',
        'posicao_motor',
        'combustivel',
        'potencia_cv',
        'cilindrada_cm3',
        'torque_kgfm',
        'direcao',
        'tracao',
        'transmissao',
        
        // Desempenho
        'velocidade_max_kmh',
        'tempo_0_100_kmh_s',
        'consumo_cidade_kml',
        'consumo_estrada_kml',
        
        // Suspensão, Freio e Roda
        'suspensao_dianteira',
        'suspensao_traseira',
        'freio_dianteiro',
        'freio_traseiro',
        'roda',
        'pneu',
        
        // Dimensões
        'comprimento_mm',
        'entre_eixos_mm',
        'altura_mm',
        'largura_mm',
        'peso_bruto_kg',
        'volume_atras_banco_l',
        'volume_cacamba_l',
        'capacidade_tanque_l',
        'portas',
        'ocupantes',
        
        // Dados adicionais
        'dados_brutos',
    ];

    /**
     * Escopo para buscar por fonte
     */
    public function scopeDaFonte($query, $fonte)
    {
        return $query->where('fonte', $fonte);
    }

    /**
     * Escopo para buscar por combustível
     */
    public function scopePorCombustivel($query, $combustivel)
    {
        return $query->where('combustivel', 'like', "%{$combustivel}%");
    }

    /**
     * Escopo para buscar por transmissão
     */
    public function scopePorTransmissao($query, $transmissao)
    {
        return $query->where('transmissao', 'like', "%{$transmissao}%");
    }

    /**
     * Escopo para buscar por tração
     */
    public function scopePorTracao($query, $tracao)
    {
        return $query->where('tracao', $tracao);
    }

    /**
     * Escopo para buscar por potência mínima
     */
    public function scopeComPotenciaMinima($query, $potencia)
    {
        return $query->where('potencia_cv', '>=', $potencia);
    }

    /**
     * Escopo para buscar por intervalo de ano (extraído do título)
     */
    public function scopePorAno($query, $ano)
    {
        return $query->where('titulo', 'like', "%{$ano}%");
    }

    /**
     * Escopo para buscar por marca/modelo (extraído do título)
     */
    public function scopePorMarcaModelo($query, $termo)
    {
        return $query->where('titulo', 'like', "%{$termo}%");
    }

    /**
     * Método para converter e salvar os dados do scraper
     */
    public static function salvarDoScraper(array $dadosScraper, string $idFonte)
{
    // Iniciar transação
    DB::beginTransaction();
    
    try {
        // Mapear os dados do scraper para os campos do modelo
        $dados = [
            'fonte' => $dadosScraper['fonte'] ?? 'ShopCar',
            'titulo' => $dadosScraper['titulo'] ?? null,
            'foto_principal' => $dadosScraper['foto_principal'] ?? null,
            'id_fonte' => $idFonte,
            'dados_brutos' => $dadosScraper,
        ];

        // Extrair dados de motorização (com tratamento de erros)
        if (isset($dadosScraper['motorizacao'])) {
            $motorizacao = $dadosScraper['motorizacao'];
            $dados['motorizacao'] = $motorizacao['motorizacao'] ?? null;
            $dados['tipo_motor'] = $motorizacao['tipo'] ?? null;
            $dados['valvulas'] = $motorizacao['valvulas'] ?? null;
            $dados['alimentacao'] = $motorizacao['alimentação'] ?? null;
            $dados['posicao_motor'] = $motorizacao['posição'] ?? null;
            $dados['combustivel'] = $motorizacao['combustível'] ?? null;
            $dados['potencia_cv'] = self::extrairNumeroStatic($motorizacao['potência (cv)'] ?? null);
            $dados['cilindrada_cm3'] = self::extrairNumeroStatic($motorizacao['cilindradas (cm3)'] ?? null);
            $dados['torque_kgfm'] = self::extrairNumeroStatic($motorizacao['torque (kgf.m)'] ?? null);
            $dados['direcao'] = $motorizacao['direção'] ?? null;
            $dados['tracao'] = $motorizacao['tração'] ?? null;
            $dados['transmissao'] = $motorizacao['transmissão'] ?? null;
        }

        // Extrair dados de desempenho
        if (isset($dadosScraper['desempenho'])) {
            $desempenho = $dadosScraper['desempenho'];
            $dados['velocidade_max_kmh'] = self::extrairNumeroStatic($desempenho['velocidade máx (km/h)'] ?? null);
            $dados['tempo_0_100_kmh_s'] = self::extrairNumeroStatic($desempenho['tempo 0-100km/h'] ?? null);
            $dados['consumo_cidade_kml'] = self::extrairNumeroStatic($desempenho['consumo cidade (km/l)'] ?? null);
            $dados['consumo_estrada_kml'] = self::extrairNumeroStatic($desempenho['consumo estrada (km/l)'] ?? null);
        }

        // Extrair dados de suspensão, freio e roda
        if (isset($dadosScraper['suspensao_freio_roda'])) {
            $suspensao = $dadosScraper['suspensao_freio_roda'];
            $dados['suspensao_dianteira'] = $suspensao['suspensão dianteira'] ?? null;
            $dados['suspensao_traseira'] = $suspensao['suspensão traseira'] ?? null;
            $dados['freio_dianteiro'] = $suspensao['freio dianteiro'] ?? null;
            $dados['freio_traseiro'] = $suspensao['freio traseiro'] ?? null;
            $dados['roda'] = $suspensao['roda'] ?? null;
            $dados['pneu'] = $suspensao['pneu'] ?? null;
        }

        // Extrair dados de dimensões
        if (isset($dadosScraper['dimensoes'])) {
            $dimensoes = $dadosScraper['dimensoes'];
            $dados['comprimento_mm'] = self::extrairNumeroStatic($dimensoes['comprimento_mm'] ?? null);
            $dados['entre_eixos_mm'] = self::extrairNumeroStatic($dimensoes['entre_eixos_mm'] ?? null);
            $dados['altura_mm'] = self::extrairNumeroStatic($dimensoes['altura_mm'] ?? null);
            $dados['largura_mm'] = self::extrairNumeroStatic($dimensoes['largura_mm'] ?? null);
            $dados['peso_bruto_kg'] = self::extrairNumeroStatic($dimensoes['peso_bruto_kg'] ?? null);
            $dados['volume_atras_banco_l'] = self::extrairNumeroStatic($dimensoes['volume_atras_banco_l'] ?? null);
            $dados['volume_cacamba_l'] = self::extrairNumeroStatic($dimensoes['volume_cacamba_l'] ?? null);
            $dados['capacidade_tanque_l'] = self::extrairNumeroStatic($dimensoes['capacidade_tanque_l'] ?? null);
            $dados['portas'] = $dimensoes['portas'] ?? null;
            $dados['ocupantes'] = $dimensoes['ocupantes'] ?? null;
        }

        // Verificar se já existe registro com mesma fonte e id_fonte
        if ($idFonte) {
            $existente = self::where('fonte', $dados['fonte'])
                ->where('id_fonte', $idFonte)
                ->first();
            
            if ($existente) {
                // Atualizar registro existente
                $existente->update($dados);
                DB::commit();
                return $existente;
            }
        }

        // Criar novo registro
        $ficha = self::create($dados);
        
        // Commit da transação
        DB::commit();
        
        return $ficha;
        
    } catch (\Exception $e) {
        // Rollback em caso de erro
        DB::rollBack();
        
        
        // Retornar false em vez de lançar exceção
        return false;
    }
}
    /**
     * Método auxiliar estático para extrair número de string
     */
    private static function extrairNumeroStatic($valor)
    {
        if (is_null($valor)) {
            return null;
        }

        // Remover unidades e espaços, manter apenas números e ponto decimal
        if (preg_match('/(\d+(?:\.\d+)?)/', (string) $valor, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Método auxiliar para extrair número de string (não estático)
     */
    private function extrairNumero($valor)
    {
        return self::extrairNumeroStatic($valor);
    }

    /**
     * Método para obter URL completa da foto
     */
    public function getFotoUrlAttribute()
    {
        if (!$this->foto_principal) {
            return null;
        }

        // Se for base64, retornar como está
        if (str_starts_with($this->foto_principal, 'data:image/')) {
            return $this->foto_principal;
        }

        // Se for URL relativa, converter para absoluta
        if (str_starts_with($this->foto_principal, '/')) {
            return 'https://www.shopcar.com.br' . $this->foto_principal;
        }

        return $this->foto_principal;
    }

    /**
     * Método para extrair marca do título
     */
    public function getMarcaAttribute()
    {
        // Tentar extrair marca do título
        // Exemplo: "Strada Adventure 1.6 16v C.E. - 2002 - 2002"
        // Geralmente o primeiro conjunto de palavras antes do número
        if (preg_match('/^([A-Za-zÀ-ÖØ-öø-ÿ\s]+)\s+\d/', $this->titulo, $matches)) {
            return trim($matches[1]);
        }
        
        return null;
    }

    /**
     * Método para extrair modelo do título
     */
    public function getModeloAttribute()
    {
        // Tentar extrair modelo completo do título
        // Exemplo: "Strada Adventure 1.6 16v C.E. - 2002 - 2002"
        // Tudo antes do primeiro traço
        if (preg_match('/^([^-]+)/', $this->titulo, $matches)) {
            return trim($matches[1]);
        }
        
        return $this->titulo;
    }

    /**
     * Método para extrair ano do título
     */
    public function getAnoAttribute()
    {
        // Extrair ano do título (ex: "2002 - 2002")
        if (preg_match('/(\d{4})\s*-\s*(\d{4})/', $this->titulo, $matches)) {
            return [
                'inicio' => $matches[1],
                'fim' => $matches[2]
            ];
        }
        
        // Tentar encontrar apenas um ano
        if (preg_match('/(\d{4})/', $this->titulo, $matches)) {
            return [
                'inicio' => $matches[1],
                'fim' => $matches[1]
            ];
        }

        return null;
    }

    /**
     * Método para extrair versão do título
     */
    public function getVersaoAttribute()
    {
        // Tentar extrair versão (ex: "1.6 16v", "1.8 16v C.E.")
        if (preg_match('/(\d+\.\d+\s+\d+v\s+[A-Z\.\s]+)/i', $this->titulo, $matches)) {
            return trim($matches[1]);
        }
        
        return null;
    }

    /**
     * Verificar se a foto é base64
     */
    public function getFotoEhBase64Attribute()
    {
        return $this->foto_principal && str_starts_with($this->foto_principal, 'data:image/');
    }

    /**
     * Obter tipo da foto base64
     */
    public function getFotoTipoAttribute()
    {
        if (!$this->foto_principal || !$this->foto_eh_base64) {
            return null;
        }
        
        if (preg_match('/data:image\/(\w+);/', $this->foto_principal, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
}