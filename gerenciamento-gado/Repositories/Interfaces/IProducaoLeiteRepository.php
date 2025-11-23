<?php
namespace GerenciamentoGado\Repositories\Interfaces;

use GerenciamentoGado\Models\ProducaoLeite;

/**
 * REPOSITORY PATTERN INTERFACE: Define contrato para operações de Produção de Leite
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - DOMAIN-SPECIFIC DESIGN: Métodos específicos para domínio de produção leiteira
 * - INTERFACE SEGREGATION: Interface focada apenas em produção, separada de Animal
 * - BUSINESS LOGIC ENCAPSULATION: Captura regras de negócio específicas do domínio
 * - REPORTING CONTRACTS: Define contratos para relatórios e consultas complexas
 * - TEMPORAL QUERIES: Especializada em consultas por período
 * 
 * MÉTODOS UTILIZADOS:
 * - Specialized Query Methods: Consultas específicas do domínio
 * - DateTime Parameters: Tipagem forte para operações temporais
 * - Aggregate Operations: Métodos para cálculos e relatórios
 * - Collection Returns: Sempre retorna arrays para múltiplos resultados
 */
interface IProducaoLeiteRepository {
    
    /**
     * CREATE OPERATION: Registra nova produção de leite
     * PORQUE: Captura diária da produção (manhã/tarde)
     * CONTRATO: Deve persistir a produção com validações de integridade
     */
    public function adicionar(ProducaoLeite $producao): void;
    
    /**
     * QUERY BY RELATIONSHIP: Busca produções por animal específico
     * PORQUE: Histórico individual de cada animal
     * CONTRATO: Retorna array ordenado por data decrescente (mais recente primeiro)
     */
    public function obterPorAnimal(int $brincoAnimal): array;
    
    /**
     * READ ALL OPERATION: Lista todas as produções
     * PORQUE: Visão geral do rebanho
     * CONTRATO: Retorna array ordenado por data decrescente
     */
    public function obterTodos(): array;
    
    /**
     * TEMPORAL QUERY: Busca produções por período específico
     * PORQUE: Relatórios mensais, semanais, análise sazonal
     * CONTRATO: Retorna array ordenado por data crescente (cronológico)
     */
    public function obterPorPeriodo(\DateTime $inicio, \DateTime $fim): array;
    
    /**
     * AGGREGATE OPERATION: Calcula totais de produção por animal
     * PORQUE: Métricas de desempenho individual
     * CONTRATO: Retorna array associativo [brinco => total] para relatórios
     */
    public function calcularTotalProducaoPorAnimal(): array;
}
?>