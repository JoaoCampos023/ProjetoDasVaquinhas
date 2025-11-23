<?php
namespace GerenciamentoGado\Repositories\Interfaces;

use GerenciamentoGado\Models\Animal;

/**
 * REPOSITORY PATTERN INTERFACE: Define contrato para operações de Animal
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - CONTRACT-FIRST DESIGN: Define o comportamento antes da implementação
 * - DEPENDENCY INVERSION: Código depende de abstrações, não de implementações
 * - OPEN/CLOSED PRINCIPLE: Novas implementações podem ser adicionadas sem modificar clientes
 * - TESTABILITY: Permite criar mocks para testes unitários
 * - SWAPPABILITY: Facilita trocar entre repositório em memória, PDO, ou outros
 * 
 * MÉTODOS UTILIZADOS:
 * - Interface Segregation: Métodos coesos e específicos para Animal
 * - Type Hinting: Tipos estritos para evitar erros
 * - Nullable Return: Retorno explícito para casos de não encontrado
 */

interface IAnimalRepository {
    
    /**
     * CREATE OPERATION: Adiciona novo animal ao repositório
     * PORQUE: Operação básica de CRUD para criação
     * CONTRATO: Deve persistir o animal conforme a implementação (memória/banco)
     */
    public function adicionar(Animal $animal): void;
    
    /**
     * UPDATE OPERATION: Atualiza animal existente
     * PORQUE: Operação básica de CRUD para atualização
     * CONTRATO: Deve atualizar todos os campos do animal identificado pelo brinco
     */
    public function atualizar(Animal $animal): void;
    
    /**
     * DELETE OPERATION: Remove animal pelo identificador
     * PORQUE: Operação básica de CRUD para exclusão
     * CONTRATO: Deve remover o animal se existir, silenciosamente se não existir
     */
    public function remover(int $brinco): void;
    
    /**
     * READ BY ID OPERATION: Busca animal específico
     * PORQUE: Acesso direto por chave primária
     * CONTRATO: Retorna Animal se encontrado, null caso contrário
     */
    public function obterPorBrinco(int $brinco): ?Animal;
    
    /**
     * READ ALL OPERATION: Lista todos os animais
     * PORQUE: Necessidade de visualização completa
     * CONTRATO: Retorna array de Animals, vazio se não houver registros
     */
    public function listarTodos(): array;
    
    /**
     * VALIDATION OPERATION: Verifica existência de brinco
     * PORQUE: Evitar duplicatas e validar operações
     * CONTRATO: Retorna booleano indicando existência sem carregar objeto completo
     */
    public function brincoExiste(int $brinco): bool;
}
?>