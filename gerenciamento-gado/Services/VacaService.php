<?php
namespace GerenciamentoGado\Services;

use GerenciamentoGado\Models\Animal;
use GerenciamentoGado\Models\Vaca;
use GerenciamentoGado\Repositories\Interfaces\IAnimalRepository;

/**
 * SPECIALIZED SERVICE: VacaService - Lógica complexa específica para vacas
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - DOMAIN EXPERTISE: Encapsula conhecimento especializado em bovinocultura leiteira
 * - COMPLEX BUSINESS LOGIC: Algoritmos específicos de eficiência e produção
 * - STRATEGY PATTERN: Diferentes cálculos baseados em características do animal
 * - REPORTING ENGINE: Geração de relatórios complexos de eficiência
 * 
 * MÉTODOS UTILIZADOS:
 * - Mathematical Modeling: Algoritmos de eficiência baseados em múltiplos fatores
 * - Statistical Analysis: Cálculos de produção estimada
 * - Filtering Logic: Seleção inteligente de animais produtivos
 * - Data Aggregation: Consolidação de métricas complexas
 */

class VacaService {
    private IAnimalRepository $animalRepository;

    public function __construct(IAnimalRepository $animalRepository) {
        $this->animalRepository = $animalRepository;
    }

    /**
     * BUSINESS INTELLIGENCE: Cálculo de eficiência produtiva
     * PORQUE: Avaliação quantitativa do potencial de produção
     * ALGORITMO: Baseado em idade, peso e estado fisiológico
     * FÓRMULA: Eficiência = f(idade) × f(peso) × f(estado_lactação)
     */
    public function calcularEficienciaProducao($animal): float {
        if (!$animal instanceof Animal) {
            throw new \InvalidArgumentException("O parâmetro deve ser uma instância de Animal");
        }

        // REGRA: Apenas fêmeas têm eficiência de produção
        if (!$animal->isFemea()) {
            return 0.0;
        }

        $idade = $animal->getIdade();
        $peso = $animal->peso;

        $eficienciaBase = 1.0;

        // FATOR IDADE: Pico entre 2-10 anos
        if ($idade < 2) {
            $eficienciaBase *= 0.7; // Muito jovem
        } elseif ($idade > 10) {
            $eficienciaBase *= 0.6; // Muito idosa
        }

        // FATOR PESO: Ideal entre 400-700kg
        if ($peso < 400) {
            $eficienciaBase *= 0.8; // Abaixo do peso ideal
        } elseif ($peso > 700) {
            $eficienciaBase *= 0.9; // Acima do peso ideal
        }

        // FATOR ESPECÍFICO PARA VACAS: Estado de lactação
        if ($animal instanceof Vaca) {
            if ($animal->estaNoPicoLactacao()) {
                $eficienciaBase *= 1.2; // Bônus no pico
            }
            
            if (!$animal->isLactante()) {
                $eficienciaBase = 0.0; // Não lactante = sem produção
            }
        }

        return max(0, min(1, $eficienciaBase)); // Normaliza entre 0 e 1
    }

    /**
     * INTELLIGENT FILTERING: Seleção de vacas produtivas
     * PORQUE: Identificar animais em condições ideais de produção
     * CRITÉRIOS: 
     *   - Fêmeas entre 2-12 anos (idade produtiva)
     *   - Opcional: Apenas lactantes
     *   - Filtros customizáveis via callback
     */
    public function obterVacasProdutivas($filtro = null, bool $apenasLactantes = true): array {
        $animais = $this->animalRepository->listarTodos();
        $vacasProdutivas = [];

        foreach ($animais as $animal) {
            // CRITÉRIOS BÁSICOS: Fêmea em idade produtiva
            if ($animal->isFemea() && $animal->getIdade() >= 2 && $animal->getIdade() <= 12) {
                
                // FILTRO OPCIONAL: Apenas lactantes
                if ($apenasLactantes) {
                    if ($animal instanceof Vaca && !$animal->isLactante()) {
                        continue;
                    }
                }

                // FILTRO CUSTOMIZÁVEL: Lógica personalizada via callback
                if ($filtro === null || $filtro($animal)) {
                    $vacasProdutivas[] = $animal;
                }
            }
        }

        return $vacasProdutivas;
    }

    /**
     * PRODUCTION FORECASTING: Estimativa de produção diária
     * PORQUE: Planejamento e projeção de produção
     * MODELO: Baseado em curva de lactação + eficiência individual
     * CURVA DE LACTAÇÃO:
     *   - Ascendente: 0-30 dias
     *   - Pico: 30-150 dias  
     *   - Declínio: 150+ dias
     */
    public function estimarProducaoDiaria(Vaca $vaca): float {
        if (!$vaca->isLactante()) {
            return 0.0;
        }

        $diasLactacao = $vaca->getDiasLactacao();
        $eficiencia = $this->calcularEficienciaProducao($vaca);
        
        // MODELO DE CURVA DE LACTAÇÃO
        if ($diasLactacao < 30) {
            $fatorLactacao = $diasLactacao / 30; // Ascendente
        } elseif ($diasLactacao <= 150) {
            $fatorLactacao = 1.0; // Pico
        } else {
            $fatorLactacao = max(0.3, 1.0 - (($diasLactacao - 150) / 300)); // Declínio
        }

        $producaoBase = $vaca->getProducaoMedia();
        return $producaoBase * $fatorLactacao * $eficiencia;
    }

    /**
     * COMPREHENSIVE REPORTING: Relatório completo de eficiência
     * PORQUE: Dashboard gerencial e tomada de decisão
     * MÉTRICAS:
     *   - Totais e distribuições
     *   - Eficiência média do rebanho
     *   - Produção estimada total
     *   - Detalhamento individual
     */
    public function gerarRelatorioEficiencia(): array {
        $animais = $this->animalRepository->listarTodos();
        $relatorio = [
            'total_animais' => count($animais),
            'total_femeas' => 0,
            'vacas_lactantes' => 0,
            'eficiencia_media' => 0,
            'producao_estimada_total' => 0,
            'detalhes' => []
        ];

        $somaEficiencia = 0;
        $contFemeas = 0;

        foreach ($animais as $animal) {
            if ($animal->isFemea()) {
                $relatorio['total_femeas']++;
                $contFemeas++;

                $eficiencia = $this->calcularEficienciaProducao($animal);
                $somaEficiencia += $eficiencia;

                $detalhe = [
                    'brinco' => $animal->brinco,
                    'nome' => $animal->nome,
                    'idade' => $animal->getIdade(),
                    'eficiencia' => $eficiencia,
                    'categoria' => $animal instanceof Vaca ? $animal->getCategoria() : 'Fêmea Básica'
                ];

                // DETALHES ESPECÍFICOS PARA VACAS
                if ($animal instanceof Vaca) {
                    $detalhe['lactante'] = $animal->isLactante();
                    $detalhe['dias_lactacao'] = $animal->getDiasLactacao();
                    $detalhe['producao_estimada'] = $this->estimarProducaoDiaria($animal);
                    
                    if ($animal->isLactante()) {
                        $relatorio['vacas_lactantes']++;
                        $relatorio['producao_estimada_total'] += $detalhe['producao_estimada'];
                    }
                }

                $relatorio['detalhes'][] = $detalhe;
            }
        }

        // CÁLCULO DA EFICIÊNCIA MÉDIA
        if ($contFemeas > 0) {
            $relatorio['eficiencia_media'] = $somaEficiencia / $contFemeas;
        }

        return $relatorio;
    }
}
?>