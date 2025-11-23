<?php
namespace GerenciamentoGado\Repositories;

use GerenciamentoGado\Models\ProducaoLeite;
use GerenciamentoGado\Repositories\Interfaces\IProducaoLeiteRepository;

class ProducaoLeiteRepository implements IProducaoLeiteRepository {
    private array $producoes = [];
    private int $nextId = 1;
    private static $instance = null;

    /**
     * SINGLETON PATTERN: Versão em memória
     * PORQUE: Consistência de dados durante execução
     * MÉTODO: Static factory method
     */
    public static function getInstance(): ProducaoLeiteRepository {
        if (self::$instance === null) {
            self::$instance = new ProducaoLeiteRepository();
        }
        return self::$instance;
    }

    /**
     * CREATE OPERATION: Adiciona produção em memória
     * PORQUE: Simular persistência sem banco
     * MÉTODO: Auto-increment manual com nextId
     */
    public function adicionar(ProducaoLeite $producao): void {
        $producao->id = $this->nextId++;
        $this->producoes[$producao->id] = $producao;
    }

    /**
     * QUERY METHOD: Filtra produções por animal
     * PORQUE: Consultas específicas do domínio
     * MÉTODO: array_filter com closure para filtragem
     */
    public function obterPorAnimal(int $brincoAnimal): array {
        $resultado = array_filter($this->producoes, function($producao) use ($brincoAnimal) {
            return $producao->brincoAnimal === $brincoAnimal;
        });

        usort($resultado, function($a, $b) {
            return $b->dataProducao <=> $a->dataProducao;
        });

        return array_values($resultado);
    }

    /**
     * READ ALL OPERATION: Lista todas produções ordenadas
     * PORQUE: Visualização completa dos dados
     * MÉTODO: usort com spaceship operator para ordenação
     */
    public function obterTodos(): array {
        $producoes = array_values($this->producoes);
        usort($producoes, function($a, $b) {
            return $b->dataProducao <=> $a->dataProducao;
        });
        return $producoes;
    }

    /**
     * QUERY METHOD: Busca por range de datas
     * PORQUE: Relatórios temporais
     * MÉTODO: array_filter com comparação de datas
     */
    public function obterPorPeriodo(\DateTime $inicio, \DateTime $fim): array {
        $resultado = array_filter($this->producoes, function($producao) use ($inicio, $fim) {
            return $producao->dataProducao >= $inicio && $producao->dataProducao <= $fim;
        });

        usort($resultado, function($a, $b) {
            return $a->dataProducao <=> $b->dataProducao;
        });

        return array_values($resultado);
    }

    /**
     * AGGREGATE METHOD: Calcula totais manualmente
     * PORQUE: Métricas sem banco de dados
     * MÉTODO: Iteração manual com acumulação
     */
    public function calcularTotalProducaoPorAnimal(): array {
        $resultado = [];

        foreach ($this->producoes as $producao) {
            $brinco = $producao->brincoAnimal;
            if (!isset($resultado[$brinco])) {
                $resultado[$brinco] = 0;
            }
            $resultado[$brinco] += $producao->getTotalDia();
        }

        return $resultado;
    }
}
?>