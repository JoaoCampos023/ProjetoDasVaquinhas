<?php
namespace GerenciamentoGado\Interfaces;

/**
 * Interface Exportavel - Define contrato para classes que podem exportar dados
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Open/Closed Principle: Novos formatos de exportação podem ser adicionados sem modificar código existente
 * - Abstração: Separa a intenção (exportar) da implementação (JSON, CSV, etc.)
 * - Reusabilidade: Múltiplas classes podem implementar exportação de forma padronizada
 * 
 * MÉTODOS UTILIZADOS:
 * - Interface segregation: Foco único em exportação
 * - Return type declaration: Garante string consistente
 */

interface Exportavel {
    public function exportar(): string;
    public function toArray(): array;
}
?>