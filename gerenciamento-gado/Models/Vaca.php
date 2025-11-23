<?php
namespace GerenciamentoGado\Models;

/**
 * INHERITANCE PATTERN: Vaca - Especialização de Animal para bovinos leiteiros
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - SPECIALIZATION: Estende Animal com atributos específicos de vacas leiteiras
 * - RICH DOMAIN MODEL: Comportamentos complexos e lógica de negócio específica
 * - STATE MANAGEMENT: Gerencia estados fisiológicos (lactação, reprodução)
 * - BUSINESS INTELLIGENCE: Algoritmos de categorização e eficiência
 * - FACTORY METHOD: Criação especializada a partir de Animal genérico
 * 
 * MÉTODOS UTILIZADOS:
 * - Inheritance: Herda propriedades e comportamentos base de Animal
 * - State Tracking: Controle de estados fisiológicos complexos
 * - Business Logic: Algoritmos baseados em conhecimento de domínio
 * - Factory Pattern: Conversão de tipos entre classes relacionadas
 */

class Vaca extends Animal {
    /**
     * PRODUCTION ATTRIBUTE: Produção média histórica em litros/dia
     * PORQUE: Base para cálculos de eficiência e projeções
     */
    private float $producaoMedia;
    
    /**
     * REPRODUCTION HISTORY: Registro completo de partos e crias
     * PORQUE: Controle genealógico e histórico reprodutivo
     */
    private array $historicoReproducao;
    
    /**
     * PHYSIOLOGICAL STATE: Indicador de estado de lactação
     * PORQUE: Fundamental para cálculos de produção e manejo
     */
    private bool $lactante;
    
    /**
     * TEMPORAL ATTRIBUTE: Data do último parto
     * PORQUE: Base para cálculo de dias em lactação
     */
    private \DateTime $dataUltimoParto;

    /**
     * CONSTRUCTOR: Extensão do construtor de Animal com atributos específicos
     * PORQUE: Inicializar tanto atributos herdados quanto específicos
     * MÉTODO: Chamada parent + inicialização de propriedades específicas
     */
    public function __construct(
        int $brinco,
        string $nome,
        \DateTime $dataNascimento,
        string $raca,
        int $brincoMae = 0,
        int $brincoPai = 0,
        float $peso = 0.0,
        float $producaoMedia = 0.0,
        bool $lactante = false,
        \DateTime $dataUltimoParto = null
    ) {
        // HERANÇA: Chama construtor pai com propriedades base
        parent::__construct($brinco, $nome, $dataNascimento, 'F', $raca, $brincoMae, $brincoPai, $peso);
        
        // INICIALIZAÇÃO DE ATRIBUTOS ESPECÍFICOS
        $this->producaoMedia = $producaoMedia;
        $this->historicoReproducao = [];
        $this->lactante = $lactante;
        $this->dataUltimoParto = $dataUltimoParto ?: new \DateTime();
    }

    /**
     * BUSINESS CLASSIFICATION: Categorização baseada em idade e estado
     * PORQUE: Classificação para manejo e relatórios
     * BUSINESS RULES:
     *   - < 2 anos: Novilha (jovem)
     *   - > 10 anos: Sênior (idade avançada)
     *   - Não lactante: Vaca seca
     *   - Lactante: Vaca em produção
     */
    public function getCategoria(): string {
        $idade = $this->getIdade();
        
        if ($idade < 2) return "Novilha (Jovem)";
        if ($idade > 10) return "Vaca Sênior";
        if (!$this->lactante) return "Vaca Seca";
        return "Vaca Lactante";
    }

    /**
     * REPRODUCTION EVENT: Registro de nascimento de cria
     * PORQUE: Atualizar estado reprodutivo e iniciar lactação
     * BUSINESS LOGIC: Parto automaticamente inicia lactação
     */
    public function adicionarCria(\DateTime $dataNascimento, string $sexo, int $brincoCria): void {
        $this->historicoReproducao[] = [
            'data' => $dataNascimento,
            'sexo' => $sexo,
            'brinco_cria' => $brincoCria,
            'tipo' => 'Parto'
        ];
        
        // MUDANÇA DE ESTADO: Parto inicia lactação
        $this->lactante = true;
        $this->dataUltimoParto = $dataNascimento;
    }

    /**
     * SUMMARY METHOD: Informação consolidada para display
     * PORQUE: Apresentação amigável em interfaces
     * MÉTODO: Concatena múltiplas informações em string formatada
     */
    public function getInformacaoDetalhada(): string {
        $categoria = $this->getCategoria();
        $idade = $this->getIdade();
        $statusLactacao = $this->lactante ? "Em Lactação" : "Seca";
        
        return "Vaca {$this->nome} ({$categoria}) - {$idade} anos - {$statusLactacao} - Produção média: {$this->producaoMedia}L/dia";
    }

    /**
     * CALCULATED PROPERTY: Dias desde último parto
     * PORQUE: Fundamental para curva de lactação e eficiência
     * MÉTODO: Date diff entre hoje e data do último parto
     */
    public function getDiasLactacao(): int {
        if (!$this->lactante) {
            return 0;
        }
        
        $hoje = new \DateTime();
        return $hoje->diff($this->dataUltimoParto)->days;
    }

    /**
     * PHYSIOLOGICAL STATE: Verifica se está no pico de lactação
     * PORQUE: Período de máxima eficiência produtiva
     * BUSINESS RULE: Pico entre 30-150 dias de lactação
     */
    public function estaNoPicoLactacao(): bool {
        $diasLactacao = $this->getDiasLactacao();
        return $this->lactante && $diasLactacao >= 30 && $diasLactacao <= 150;
    }

    // GETTERS AND SETTERS: Encapsulamento para propriedades específicas

    public function getProducaoMedia(): float {
        return $this->producaoMedia;
    }

    public function setProducaoMedia(float $producaoMedia): void {
        if ($producaoMedia >= 0) {
            $this->producaoMedia = $producaoMedia;
        }
    }

    public function isLactante(): bool {
        return $this->lactante;
    }

    public function setLactante(bool $lactante): void {
        $this->lactante = $lactante;
        if (!$lactante) {
            $this->dataUltimoParto = new \DateTime();
        }
    }

    public function getDataUltimoParto(): \DateTime {
        return $this->dataUltimoParto;
    }

    public function getHistoricoReproducao(): array {
        return $this->historicoReproducao;
    }

    /**
     * FACTORY METHOD: Conversão de Animal genérico para Vaca especializada
     * PORQUE: Migração de dados ou especialização em tempo de execução
     * VALIDATION: Apenas fêmeas podem ser convertidas em Vaca
     */
    public static function criarDeAnimal(Animal $animal, float $producaoMedia = 0.0): Vaca {
        if ($animal->sexo !== 'F') {
            throw new \InvalidArgumentException("Apenas animais do sexo feminino podem ser convertidos em Vaca");
        }

        return new Vaca(
            $animal->brinco,
            $animal->nome,
            $animal->dataNascimento,
            $animal->raca,
            $animal->brincoMae,
            $animal->brincoPai,
            $animal->peso,
            $producaoMedia
        );
    }
}
?>