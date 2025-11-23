<?php
namespace GerenciamentoGado\Services;

use GerenciamentoGado\Models\ProducaoLeite;
use GerenciamentoGado\Repositories\Interfaces\IProducaoLeiteRepository;
use GerenciamentoGado\Repositories\AnimalPDORepository;

/**
 * SERVICE PATTERN: ProducaoLeiteService - Especializado em operações de produção
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - DOMAIN-SPECIFIC SERVICE: Focado exclusivamente em produção de leite
 * - CROSS-ENTITY COORDINATION: Coordena entre Produção e Animal
 * - BUSINESS RULE ENFORCEMENT: Aplica regras específicas de produção
 * - VALIDATION ORCHESTRATION: Combina validações de múltiplas entidades
 * 
 * MÉTODOS UTILIZADOS:
 * - Multi-repository Coordination: Usa dois repositórios diferentes
 * - Domain Rule Validation: Regras específicas de produção leiteira
 * - Temporal Logic: Validações baseadas em datas e períodos
 */

class ProducaoLeiteService {
    private IProducaoLeiteRepository $producaoRepository;
    private AnimalPDORepository $animalRepository;

    /**
     * MULTIPLE DEPENDENCIES: Dois repositórios para coordenação entre entidades
     * PORQUE: Produção depende da existência e características do animal
     */
    public function __construct(IProducaoLeiteRepository $producaoRepository, AnimalPDORepository $animalRepository) {
        $this->producaoRepository = $producaoRepository;
        $this->animalRepository = $animalRepository;
    }

    /**
     * CORE BUSINESS OPERATION: Registro de produção diária
     * PORQUE: Caso de uso principal do sistema de produção
     * BUSINESS RULES:
     *   - Quantidades não podem ser negativas
     *   - Animal deve existir no sistema
     *   - Apenas fêmeas podem produzir leite
     *   - Validações de integridade de dados
     */
    public function registrarProducao(ProducaoLeite $producao): void {
        // VALIDAÇÃO DE DADOS BÁSICOS
        if ($producao->quantidadeManha < 0 || $producao->quantidadeTarde < 0) {
            throw new \InvalidArgumentException("Quantidades não podem ser negativas");
        }

        // VERIFICAÇÃO DE EXISTÊNCIA DO ANIMAL
        $animal = $this->animalRepository->obterPorBrinco($producao->brincoAnimal);
        
        if ($animal === null) {
            throw new \InvalidArgumentException("Animal não encontrado");
        }

        // REGRA DE NEGÓCIO: Apenas fêmeas produzem leite
        if ($animal->sexo !== 'F') {
            throw new \InvalidArgumentException("Produção de leite permitida apenas para fêmeas (vacas)");
        }

        $this->producaoRepository->adicionar($producao);
    }

    /**
     * QUERY OPERATION: Histórico de produção por animal
     * PORQUE: Acompanhamento individual de desempenho
     * MÉTODO: Delegação direta para repositório especializado
     */
    public function obterProducoesPorAnimal(int $brincoAnimal): array {
        return $this->producaoRepository->obterPorAnimal($brincoAnimal);
    }

    /**
     * QUERY OPERATION: Todas as produções do sistema
     * PORQUE: Visão geral e relatórios completos
     */
    public function obterTodasProducoes(): array {
        return $this->producaoRepository->obterTodos();
    }

    /**
     * TEMPORAL QUERY: Produções em período específico
     * PORQUE: Relatórios mensais, trimestrais, anuais
     * BUSINESS RULE: Data inicial não pode ser maior que final
     */
    public function obterProducoesPorPeriodo(\DateTime $inicio, \DateTime $fim): array {
        if ($inicio > $fim) {
            throw new \InvalidArgumentException("Data inicial não pode ser maior que data final");
        }

        return $this->producaoRepository->obterPorPeriodo($inicio, $fim);
    }

    /**
     * AGGREGATE OPERATION: Totais de produção por animal
     * PORQUE: Métricas de desempenho individual
     * MÉTODO: Delegação para repositório com cálculo agregado
     */
    public function calcularTotalProducaoPorAnimal(): array {
        return $this->producaoRepository->calcularTotalProducaoPorAnimal();
    }
}
?>