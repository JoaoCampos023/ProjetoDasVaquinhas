<?php
namespace GerenciamentoGado\Interfaces;

/**
 * Interface Repositorio - Define contrato padrão para operações CRUD
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Repository Pattern: Isola a lógica de acesso a dados da lógica de negócio
 * - Testabilidade: Permite mock de repositórios para testes unitários
 * - Flexibilidade: Facilita troca de implementação (MySQL, PostgreSQL, etc.)
 * - Contrato consistente: Todas as entidades terão mesma interface de persistência
 * 
 * MÉTODOS UTILIZADOS:
 * - CRUD operations: Create, Read, Update, Delete padrão
 * - Type hints: Garante tipos consistentes nos parâmetros e retornos
 * - Nullable return: Permite retorno null quando registro não existe
 */

interface Repositorio {
    public function salvar($obj): bool;
    public function listar(): array;
    public function buscarPorId($id): ?object;
    public function atualizar($obj): bool;
    public function deletar($id): bool;
}
?>