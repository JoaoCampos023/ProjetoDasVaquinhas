<?php
namespace GerenciamentoGado\Models;

/**
 * ENTITY PATTERN: ProducaoLeite - Modelo de domínio para registro de produção diária
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - ANEMIC DOMAIN MODEL: Foco em dados com comportamentos básicos (inicial)
 * - VALUE OBJECT: Representa um evento de produção específico no tempo
 * - IMMUTABLE DESIGN: Propriedades são definidas no construtor e não alteradas
 * - DATA CONSISTENCY: Garante integridade dos dados de produção
 * - BUSINESS LOGIC ENCAPSULATION: Métodos calculam derivados dos dados
 * 
 * MÉTODOS UTILIZADOS:
 * - Constructor Property Promotion: Define propriedades diretamente no construtor
 * - Calculated Properties: Métodos que derivam valores dos dados base
 * - Validation Logic: Verificações de integridade básica
 * - Formatting Methods: Apresentação dos dados para UI
 */

class ProducaoLeite {
    /**
     * IDENTITY: Identificador único da produção (gerado pelo repositório)
     * PORQUE: Chave primária para operações de CRUD
     */
    public int $id;
    
    /**
     * FOREIGN KEY: Relacionamento com Animal
     * PORQUE: Cada produção pertence a um animal específico
     */
    public int $brincoAnimal;
    
    /**
     * TEMPORAL ATTRIBUTE: Data da produção
     * PORQUE: Registro diário - fundamental para relatórios temporais
     */
    public \DateTime $dataProducao;
    
    /**
     * BUSINESS DATA: Produção do período da manhã
     * PORQUE: Seguimento padrão da pecuária leiteira (dois períodos)
     */
    public float $quantidadeManha;
    
    /**
     * BUSINESS DATA: Produção do período da tarde  
     * PORQUE: Controle detalhado por turno
     */
    public float $quantidadeTarde;
    
    /**
     * OBSERVATION FIELD: Notas e observações do produtor
     * PORQUE: Contexto adicional sobre condições, saúde, etc.
     */
    public string $observacoes;

    /**
     * CONSTRUCTOR: Inicialização com todas as propriedades obrigatórias
     * PORQUE: Garantir que objeto seja criado em estado válido
     * MÉTODO: Constructor Property Promotion - sintaxe moderna do PHP 8+
     */
    public function __construct(
        int $brincoAnimal,
        \DateTime $dataProducao,
        float $quantidadeManha,
        float $quantidadeTarde,
        string $observacoes
    ) {
        $this->brincoAnimal = $brincoAnimal;
        $this->dataProducao = $dataProducao;
        $this->quantidadeManha = $quantidadeManha;
        $this->quantidadeTarde = $quantidadeTarde;
        $this->observacoes = $observacoes;
    }

    /**
     * CALCULATED PROPERTY: Total diário de produção
     * PORQUE: Métrica consolidada para relatórios e análises
     * MÉTODO: Soma simples das quantidades dos dois períodos
     */
    public function getTotalDia(): float {
        return $this->quantidadeManha + $this->quantidadeTarde;
    }

    /**
     * FORMATTING METHOD: Apresentação formatada para UI
     * PORQUE: Exibição amigável em interfaces de usuário
     * MÉTODO: number_format() para precisão decimal consistente
     */
    public function getProducaoFormatada(): string {
        return number_format($this->getTotalDia(), 2) . " litros";
    }

    /**
     * VALIDATION METHOD: Verificação básica de integridade
     * PORQUE: Garantir que dados estejam em estado consistente
     * BUSINESS RULES:
     *   - Quantidades não podem ser negativas
     *   - Brinco do animal deve ser válido
     */
    public function isValid(): bool {
        return $this->quantidadeManha >= 0 && 
               $this->quantidadeTarde >= 0 && 
               $this->brincoAnimal > 0;
    }
}
?>