<?php
namespace GerenciamentoGado\Traits;

/**
 * TRAIT PATTERN: JsonExport - Implementa exportação em formato JSON
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - HORIZONTAL REUSE: Permite que múltiplas classes não-relacionadas reutilizem a mesma funcionalidade
 * - MIXIN PATTERN: Adiciona comportamento a classes sem herança hierárquica
 * - INTERFACE IMPLEMENTATION: Fornece implementação concreta para interfaces como Exportavel
 * - FORMAT STANDARDIZATION: JSON é formato universal para APIs e intercâmbio de dados
 * - READABILITY: Saída formatada com indentação para debugging e inspeção humana
 * 
 * MÉTODOS UTILIZADOS:
 * - Trait Composition: Mistura de código em classes heterogêneas
 * - JSON Encoding: Serialização nativa do PHP com opções de formatação
 * - Method Dependency: Assume que a classe usando o trait possui método toArray()
 * - Unicode Preservation: Mantém caracteres especiais e acentuação
 */

trait JsonExport {
    
    /**
     * EXPORT OPERATION: Converte objeto para formato JSON
     * PORQUE: Interoperabilidade com outras sistemas e APIs
     * MÉTODO: json_encode() com flags para formatação legível
     * DEPENDÊNCIA: Classe deve implementar toArray() para fornecer dados
     */
    public function exportarJson(): string {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
?>