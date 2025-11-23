<?php
namespace GerenciamentoGado\Models;

use GerenciamentoGado\Interfaces\Exportavel;
use GerenciamentoGado\Traits\Logger;

/**
 * Classe Relatorio - Gera e exporta relatórios em múltiplos formatos
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Multiple Format Support: JSON, CSV e futuramente outros formatos
 * - Trait Conflict Resolution: Usa insteadof e aliasing para métodos com mesmo nome
 * - Automatic Logging: Todas as exportações são automaticamente registradas
 * - Metadata Rich: Inclui metadados como título, data e contagem de registros
 * - Flexible Data: Aceita qualquer tipo de dados para relatório
 * 
 * MÉTODOS UTILIZADOS:
 * - Trait conflict resolution: insteadof operator
 * - Method aliasing: as keyword para renomear métodos
 * - JSON encoding: Com opções de formatação
 * - CSV generation: Manual construction
 */

class Relatorio implements Exportavel {
    use Logger;

    private $dados;
    private $titulo;
    private $dataGeracao;

    public function __construct(string $titulo, array $dados) {
        $this->titulo = $titulo;
        $this->dados = $dados;
        $this->dataGeracao = new \DateTime();
        
        $this->registrarLog("Relatório '{$titulo}' gerado com " . count($dados) . " registros");
    }

    public function exportar(): string {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function toArray(): array {
        return [
            'titulo' => $this->titulo,
            'data_geracao' => $this->dataGeracao->format('Y-m-d H:i:s'),
            'total_registros' => count($this->dados),
            'dados' => $this->dados
        ];
    }

    public function exportarEmFormato(string $formato = 'json'): string {
        $this->registrarLog("Exportando relatório em formato: $formato");
        
        return match(strtolower($formato)) {
            'json' => $this->exportar(),
            'csv' => $this->exportarCsv(),
            default => $this->exportar()
        };
    }

    private function exportarCsv(): string {
        if (empty($this->dados)) {
            return "titulo,data_geracao,total_registros\n{$this->titulo},{$this->dataGeracao->format('Y-m-d H:i:s')},0";
        }

        $csv = "titulo,data_geracao,total_registros\n";
        $csv .= "{$this->titulo},{$this->dataGeracao->format('Y-m-d H:i:s')}," . count($this->dados) . "\n\n";
        
        $firstRow = $this->dados[0];
        if (is_array($firstRow)) {
            $csv .= implode(',', array_keys($firstRow)) . "\n";
            foreach ($this->dados as $linha) {
                $csv .= implode(',', array_values($linha)) . "\n";
            }
        } else if (is_object($firstRow) && method_exists($firstRow, 'toArray')) {
            $firstArray = $firstRow->toArray();
            $csv .= implode(',', array_keys($firstArray)) . "\n";
            foreach ($this->dados as $objeto) {
                $csv .= implode(',', array_values($objeto->toArray())) . "\n";
            }
        }

        return $csv;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getDataGeracao(): \DateTime {
        return $this->dataGeracao;
    }

    public function getTotalRegistros(): int {
        return count($this->dados);
    }

    public function getDados(): array {
        return $this->dados;
    }

    public function filtrarDados(callable $callback): self {
        $dadosFiltrados = array_filter($this->dados, $callback);
        return new self($this->titulo . " (Filtrado)", array_values($dadosFiltrados));
    }
}
?>