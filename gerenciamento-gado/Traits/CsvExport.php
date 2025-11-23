<?php
namespace GerenciamentoGado\Traits;

/**
 * TRAIT PATTERN: CsvExport - Implementação alternativa de exportação
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - FORMAT DIVERSITY: Oferece alternativa ao JSON para diferentes use cases
 * - SPREADSHEET COMPATIBILITY: CSV é ideal para Excel e ferramentas de negócio
 * - PERFORMANCE: Formato mais leve que JSON para grandes volumes de dados
 * - METHOD ALIASING: Permite coexistência com JsonExport na mesma classe
 * - DATA PROCESSING: Converte estruturas complexas em formato tabular plano
 * 
 * MÉTODOS UTILIZADOS:
 * - CSV Formatting: Implementação manual do padrão RFC 4180
 * - Data Type Handling: Conversão inteligente de DateTime, arrays e booleanos
 * - Escape Handling: Tratamento correto de aspas e caracteres especiais
 * - Array Structure Detection: Suporte a dados simples e coleções
 */

trait CsvExport {
    
    /**
     * CSV EXPORT: Converte dados para formato CSV
     * PORQUE: Compatibilidade com planilhas e ferramentas de análise
     * MÉTODO: Geração manual com tratamento de edge cases
     * DETECÇÃO: Identifica automaticamente se é item único ou coleção
     */
    public function exportarCsv(): string {
        $dados = $this->toArray();
        
        if (empty($dados)) {
            return '';
        }

        // DETECTION PATTERN: Identifica se é array de registros ou registro único
        if (isset($dados[0]) && is_array($dados[0])) {
            $output = '';
            
            $cabecalho = array_keys($dados[0]);
            $output .= $this->formatarLinhaCsv($cabecalho) . "\n";
            
            foreach ($dados as $registro) {
                $output .= $this->formatarLinhaCsv($registro) . "\n";
            }
            
            return $output;
        }
        
        // SINGLE RECORD: Formata registro único com cabeçalho
        $cabecalho = array_keys($dados);
        $valores = array_values($dados);
        
        return $this->formatarLinhaCsv($cabecalho) . "\n" . 
               $this->formatarLinhaCsv($valores);
    }
    
    /**
     * CSV FORMATTING: Formata linha individual segundo padrão CSV
     * PORQUE: Conformidade com padrão RFC 4180 e ferramentas comuns
     * MÉTODO: Escape manual de caracteres especiais e delimitação
     * TYPE CONVERSION: Conversão inteligente de tipos complexos para string
     */
    private function formatarLinhaCsv(array $array): string {
        return implode(',', array_map(function($item) {
            // TYPE HANDLING: Conversão de tipos complexos para representação string
            if ($item instanceof \DateTime) {
                $item = $item->format('Y-m-d H:i:s');
            } elseif (is_array($item)) {
                $item = json_encode($item, JSON_UNESCAPED_UNICODE);
            } elseif (is_bool($item)) {
                $item = $item ? 'true' : 'false';
            } elseif ($item === null) {
                $item = '';
            }
            
            $item = (string) $item;
            $item = str_replace('"', '""', $item);
            if (strpos($item, ',') !== false || strpos($item, '"') !== false || strpos($item, "\n") !== false) {
                $item = '"' . $item . '"';
            }
            return $item;
        }, $array));
    }
}
?>