<?php
namespace GerenciamentoGado\Repositories;

use GerenciamentoGado\Config\PDOConnection;
use GerenciamentoGado\Repositories\Interfaces\IAnimalRepository;
use GerenciamentoGado\Models\Animal;

/**
 * DATA MAPPER PATTERN: Implementação completa com PDO
 * PORQUE: Separar completamente modelo de domínio do modelo de dados
 * BENEFÍCIOS: Segurança, performance, transações, tratamento de erros
 */
class AnimalPDORepository implements IAnimalRepository {
    private $pdo;

    /**
     * DEPENDENCY INJECTION: Conexão PDO injetada via singleton
     * PORQUE: Reutilização de conexão e baixo acoplamento
     */
    public function __construct() {
        $this->pdo = PDOConnection::getInstance()->getConnection();
    }

    // ADAPTER METHODS: Adaptam interface para métodos existentes

    /**
     * ADAPTER PATTERN: Adapta adicionar para salvar
     * PORQUE: Manter compatibilidade com interface
     */
    public function adicionar(Animal $animal): void {
        $this->salvar($animal);
    }

    /**
     * ADAPTER PATTERN: Adapta atualizar para salvar
     * PORQUE: Unificar lógica de insert/update
     */
    public function atualizar(Animal $animal): void {
        $this->salvar($animal);
    }

    /**
     * ADAPTER PATTERN: Adapta remover para deletar
     * PORQUE: Padronizar nomenclatura
     */
    public function remover(int $brinco): void {
        $this->deletar($brinco);
    }

    /**
     * ADAPTER PATTERN: Adapta obterPorBrinco para buscarPorId
     * PORQUE: Manter interface consistente
     */
    public function obterPorBrinco(int $brinco): ?Animal {
        return $this->buscarPorId($brinco);
    }

    /**
     * ADAPTER PATTERN: Adapta listarTodos para listar
     * PORQUE: Interface fluente e intuitiva
     */
    public function listarTodos(): array {
        return $this->listar();
    }

    /**
     * VALIDATION METHOD: Verifica existência via busca
     * PORQUE: Reutilizar lógica existente
     */
    public function brincoExiste(int $brinco): bool {
        $animal = $this->buscarPorId($brinco);
        return $animal !== null;
    }

    // CORE REPOSITORY METHODS

    /**
     * UPSERT OPERATION: Insere ou atualiza automaticamente
     * PORQUE: Simplificar API - método inteligente
     * MÉTODO: Verificação de existência + prepared statements
     */
    public function salvar($obj): bool {
        if (!$obj instanceof Animal) {
            throw new \InvalidArgumentException("Objeto deve ser uma instância de Animal");
        }

        $obj->validar(); // BUSINESS RULE VALIDATION

        try {
            // STRATEGY PATTERN: Decide dinamicamente entre INSERT/UPDATE
            if ($this->brincoExiste($obj->brinco)) {
                $sql = "UPDATE animais SET 
                        nome = :nome, 
                        data_nascimento = :data_nascimento, 
                        sexo = :sexo, 
                        raca = :raca, 
                        brinco_mae = :brinco_mae, 
                        brinco_pai = :brinco_pai, 
                        peso = :peso 
                        WHERE brinco = :brinco";
            } else {
                $sql = "INSERT INTO animais (brinco, nome, data_nascimento, sexo, raca, brinco_mae, brinco_pai, peso) 
                        VALUES (:brinco, :nome, :data_nascimento, :sexo, :raca, :brinco_mae, :brinco_pai, :peso)";
            }
            
            $stmt = $this->pdo->prepare($sql);
            
            $params = [
                ':brinco' => $obj->brinco,
                ':nome' => $obj->nome,
                ':data_nascimento' => $obj->dataNascimento->format('Y-m-d'),
                ':sexo' => $obj->sexo,
                ':raca' => $obj->raca,
                ':brinco_mae' => $obj->brincoMae,
                ':brinco_pai' => $obj->brincoPai,
                ':peso' => $obj->peso
            ];
            
            return $stmt->execute($params);
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao salvar animal: " . $e->getMessage());
        }
    }

    /**
     * READ ALL OPERATION: Busca todos os animais
     * PORQUE: Operação básica de listagem
     * MÉTODO: SQL simples com ordenação
     */
    public function listar(): array {
        try {
            $sql = "SELECT * FROM animais ORDER BY brinco";
            $stmt = $this->pdo->query($sql);
            
            $animais = [];
            while ($row = $stmt->fetch()) {
                $animais[] = $this->createAnimalFromRow($row);
            }
            
            return $animais;
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao listar animais: " . $e->getMessage());
        }
    }

    /**
     * READ BY ID OPERATION: Busca animal específico
     * PORQUE: Operação básica de CRUD
     * MÉTODO: Prepared statement com parameter binding
     */
    public function buscarPorId($id): ?Animal {
        try {
            $sql = "SELECT * FROM animais WHERE brinco = :brinco";
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->execute([':brinco' => $id]);
            
            $row = $stmt->fetch();
            if ($row) {
                return $this->createAnimalFromRow($row);
            }
            
            return null;
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao buscar animal: " . $e->getMessage());
        }
    }

    /**
     * DELETE OPERATION: Remove animal do banco
     * PORQUE: Operação básica de CRUD
     * MÉTODO: Prepared statement para segurança
     */
    public function deletar($id): bool {
        try {
            $sql = "DELETE FROM animais WHERE brinco = :brinco";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([':brinco' => $id]);
            
        } catch (\PDOException $e) {
            throw new \Exception("Erro ao deletar animal: " . $e->getMessage());
        }
    }

    /**
     * DATA MAPPER: Converte linha do banco para objeto Animal
     * PORQUE: Separar modelo de persistência do modelo de domínio
     * MÉTODO: Factory method com type casting
     */
    private function createAnimalFromRow(array $row): Animal {
        $animal = new Animal(
            $row['brinco'],
            $row['nome'],
            \DateTime::createFromFormat('Y-m-d', $row['data_nascimento']),
            $row['sexo'],
            $row['raca'],
            $row['brinco_mae'],
            $row['brinco_pai'],
            floatval($row['peso'])
        );

        return $animal;
    }
}
?>