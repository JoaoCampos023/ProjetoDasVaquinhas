<?php
namespace GerenciamentoGado\Repositories;

use GerenciamentoGado\Models\Animal;
use GerenciamentoGado\Repositories\Interfaces\IAnimalRepository;

class AnimalRepository implements IAnimalRepository {
    private array $animais = [];
    private static $instance = null;

    /**
     * SINGLETON PATTERN: Garante que apenas uma instância do repositório exista
     * PORQUE: Economiza recursos de memória e mantém consistência dos dados em memória
     * MÉTODO: Static factory method com verificação de instância
     */
    public static function getInstance(): AnimalRepository {
        if (self::$instance === null) {
            self::$instance = new AnimalRepository();
        }
        return self::$instance;
    }

    /**
     * REPOSITORY PATTERN: Isola a lógica de persistência em memória
     * PORQUE: Permite trocar implementação (memória/banco) sem afetar o domínio
     * MÉTODO: Uso de array associativo para simular banco de dados
     */
    public function adicionar(Animal $animal): void {
        $this->animais[$animal->brinco] = $animal;
    }

    /**
     * UPDATE OPERATION: Atualiza animal existente baseado no brinco
     * PORQUE: Brinco funciona como chave primária natural
     * MÉTODO: Verificação de existência antes de atualizar
     */
    public function atualizar(Animal $animal): void {
        if (isset($this->animais[$animal->brinco])) {
            $this->animais[$animal->brinco] = $animal;
        }
    }

    /**
     * DELETE OPERATION: Remove animal pelo identificador único
     * PORQUE: Operação básica de CRUD
     * MÉTODO: Uso de unset() para remover do array
     */
    public function remover(int $brinco): void {
        unset($this->animais[$brinco]);
    }

    /**
     * READ OPERATION: Busca animal específico por chave primária
     * PORQUE: Acesso direto a entidade por identificador
     * MÉTODO: Array access com null coalescing operator
     */
    public function obterPorBrinco(int $brinco): ?Animal {
        return $this->animais[$brinco] ?? null;
    }

    /**
     * READ ALL OPERATION: Lista todos os animais
     * PORQUE: Necessidade de visualização completa dos dados
     * MÉTODO: array_values() para reindexar array associativo
     */
    public function listarTodos(): array {
        return array_values($this->animais);
    }

    /**
     * VALIDATION METHOD: Verifica existência de brinco
     * PORQUE: Evitar duplicatas e validar operações
     * MÉTODO: isset() para verificação eficiente de chave
     */
    public function brincoExiste(int $brinco): bool {
        return isset($this->animais[$brinco]);
    }
}
?>