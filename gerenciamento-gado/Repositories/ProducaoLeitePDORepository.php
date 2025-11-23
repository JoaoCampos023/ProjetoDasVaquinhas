<?php
namespace GerenciamentoGado\Repositories;

use GerenciamentoGado\Config\PDOConnection;
use GerenciamentoGado\Repositories\Interfaces\IProducaoLeiteRepository;
use GerenciamentoGado\Models\ProducaoLeite;

class ProducaoLeitePDORepository implements IProducaoLeiteRepository {
    private \PDO $pdo;

    /**
     * DEPENDENCY INJECTION: Injeção via construtor
     * PORQUE: Baixo acoplamento e facilidade de teste
     * MÉTODO: Uso de singleton pattern para conexão PDO
     */
    public function __construct() {
        $this->pdo = PDOConnection::getInstance()->getConnection();
    }

    /**
     * ADAPTER PATTERN: Adapta método adicionar para salvar
     * PORQUE: Manter compatibilidade com interface
     * MÉTODO: Delegation para método principal
     */
    public function adicionar(ProducaoLeite $producao): void {
        $this->salvar($producao);
    }

    /**
     * CREATE OPERATION: Persiste produção no banco
     * PORQUE: Operação básica de CRUD com banco real
     * MÉTODO: Prepared statements com parameter binding
     */
    public function salvar(ProducaoLeite $producao): bool {
        try {
            $sql = "INSERT INTO producao_leite (brinco_animal, data_producao, quantidade_manha, quantidade_tarde, observacoes) 
                    VALUES (:brinco_animal, :data_producao, :quantidade_manha, :quantidade_tarde, :observacoes)";
            
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':brinco_animal' => $producao->brincoAnimal,
                ':data_producao' => $producao->dataProducao->format('Y-m-d'),
                ':quantidade_manha' => $producao->quantidadeManha,
                ':quantidade_tarde' => $producao->quantidadeTarde,
                ':observacoes' => $producao->observacoes
            ]);
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao salvar produção: " . $e->getMessage());
        }
    }

    /**
     * READ OPERATION: Busca produções por animal específico
     * PORQUE: Relacionamento 1:N entre animal e produções
     * MÉTODO: SQL com WHERE clause e ORDER BY
     */
    public function obterPorAnimal(int $brincoAnimal): array {
        try {
            $sql = "SELECT * FROM producao_leite WHERE brinco_animal = :brinco_animal ORDER BY data_producao DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':brinco_animal' => $brincoAnimal]);
            
            $producoes = [];
            while ($row = $stmt->fetch()) {
                $producoes[] = $this->createProducaoFromRow($row);
            }
            
            return $producoes;
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao buscar produções: " . $e->getMessage());
        }
    }

    /**
     * READ ALL OPERATION: Lista todas as produções
     * PORQUE: Relatórios e visão geral do sistema
     * MÉTODO: SQL simples com ordenação por data
     */
    public function obterTodos(): array {
        try {
            $sql = "SELECT * FROM producao_leite ORDER BY data_producao DESC";
            $stmt = $this->pdo->query($sql);
            
            $producoes = [];
            while ($row = $stmt->fetch()) {
                $producoes[] = $this->createProducaoFromRow($row);
            }
            
            return $producoes;
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao listar produções: " . $e->getMessage());
        }
    }

    /**
     * QUERY METHOD: Busca produções por período
     * PORQUE: Relatórios temporais e análises
     * MÉTODO: SQL com BETWEEN para range de datas
     */
    public function obterPorPeriodo(\DateTime $inicio, \DateTime $fim): array {
        try {
            $sql = "SELECT * FROM producao_leite 
                    WHERE data_producao BETWEEN :inicio AND :fim 
                    ORDER BY data_producao";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':inicio' => $inicio->format('Y-m-d'),
                ':fim' => $fim->format('Y-m-d')
            ]);
            
            $producoes = [];
            while ($row = $stmt->fetch()) {
                $producoes[] = $this->createProducaoFromRow($row);
            }
            
            return $producoes;
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao buscar produções por período: " . $e->getMessage());
        }
    }

    /**
     * AGGREGATE METHOD: Calcula totais por animal
     * PORQUE: Métricas e relatórios consolidados
     * MÉTODO: SQL com SUM() e GROUP BY
     */
    public function calcularTotalProducaoPorAnimal(): array {
        try {
            $sql = "SELECT brinco_animal, SUM(quantidade_manha + quantidade_tarde) as total 
                    FROM producao_leite 
                    GROUP BY brinco_animal";
            
            $stmt = $this->pdo->query($sql);
            
            $resultado = [];
            while ($row = $stmt->fetch()) {
                $resultado[$row['brinco_animal']] = floatval($row['total']);
            }
            
            return $resultado;
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao calcular totais: " . $e->getMessage());
        }
    }

    /**
     * DATA MAPPER PATTERN: Converte dados do banco para objetos
     * PORQUE: Separar modelo de domínio do modelo de dados
     * MÉTODO: Factory method para criação de objetos
     */
    private function createProducaoFromRow(array $row): ProducaoLeite {
        return new ProducaoLeite(
            $row['brinco_animal'],
            \DateTime::createFromFormat('Y-m-d', $row['data_producao']),
            floatval($row['quantidade_manha']),
            floatval($row['quantidade_tarde']),
            $row['observacoes']
        );
    }
}
?>