<?php
namespace GerenciamentoGado\Models;

$loggerPaths = [
    // Caminhos relativos
    __DIR__ . '/../Traits/Logger.php',
    __DIR__ . '/../../Traits/Logger.php',
    // Caminhos absolutos do seu projeto
    'C:/laragon/www/Aulas/gerenciamento-gado/Traits/Logger.php',
    'C:/laragon/www/Aulas/Nova pasta/gerenciamento-gado/Traits/Logger.php',
];

$loggerCarregado = false;

foreach ($loggerPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $loggerCarregado = true;
        break;
    }
}

// Se não encontrou, cria um trait Logger mínimo como fallback
if (!$loggerCarregado) {
    eval('
        namespace GerenciamentoGado\Traits;
        trait Logger {
            public function registrarLog(string $mensagem): void {
                $timestamp = date("Y-m-d H:i:s");
                $classe = get_class($this);
                $logEntry = "[$timestamp] [$classe] $mensagem" . PHP_EOL;
                echo "LOG (Fallback): $logEntry";
                
                // Tenta salvar em arquivo
                $logFile = __DIR__ . "/../../logs/sistema.log";
                if (is_writable(dirname($logFile))) {
                    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
                }
            }
            
            public function registrarErro(string $mensagem): void {
                $this->registrarLog("ERRO: $mensagem");
            }
            
            public function registrarOperacao(string $operacao): void {
                $this->registrarLog("OPERAÇÃO: $operacao");
            }
        }
    ');
}

// ==================================================
// INTERFACE EXPORTAVEL
// ==================================================

interface Exportavel {
    public function exportar(): string;
    public function toArray(): array;
}

// ==================================================
// CLASSE ANIMAL COMPLETA
// ==================================================

use GerenciamentoGado\Traits\Logger;

/**
 * Classe Animal - Representa um animal no sistema com todas as funcionalidades
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Herança: Herda propriedades e métodos comuns de Modelo (ID, timestamps, validação)
 * - Interface Implementation: Implementa Exportavel para permitir serialização em JSON
 * - Trait Composition: Usa JsonExport para fornecer implementação pronta de exportação
 * - Backward Compatibility: Mantém toda interface pública existente do sistema original
 * - Encapsulamento Forte: Atributos públicos mantidos mas com validação robusta
 * - Princípio SOLID: Segregação de interfaces e responsabilidade única
 * 
 * MÉTODOS UTILIZADOS:
 * - Constructor chaining: Inicialização completa com registro automático
 * - Trait usage: Adiciona funcionalidade sem alterar hierarquia de classes
 * - Abstract method implementation: Fornece validação concreta exigida pelo pai
 * - Interface implementation: Cumpre contrato Exportavel via trait
 * - Getter/Setter patterns: Encapsulamento onde necessário
 */

class Animal implements Exportavel {
    use Logger;

    // Propriedades públicas para acesso direto
    public int $brinco;
    public string $nome;
    public \DateTime $dataNascimento;
    public string $sexo;
    public string $raca;
    public int $brincoMae;
    public int $brincoPai;
    public float $peso;

    /**
     * Construtor da classe Animal
    */
    public function __construct(
        int $brinco,
        string $nome, 
        \DateTime $dataNascimento,
        string $sexo,
        string $raca,
        int $brincoMae = 0,
        int $brincoPai = 0,
        float $peso = 0.0
    ) {
        // Inicializa propriedades
        $this->brinco = $brinco;
        $this->nome = $nome;
        $this->dataNascimento = $dataNascimento;
        $this->sexo = $sexo;
        $this->raca = $raca;
        $this->brincoMae = $brincoMae;
        $this->brincoPai = $brincoPai;
        $this->peso = $peso;
        
        // Valida os dados
        $this->validar();
        
        // Registra a criação
        $this->registrarLog("Animal '{$nome}' (Brinco: {$brinco}) criado com sucesso");
    }

    /**
     * Verifica se o animal é fêmea
        */
    public function isFemea(): bool {
        return strtoupper($this->sexo) === 'F';
    }

    /**
     * Calcula a idade do animal em anos
     */
    public function getIdade(): int {
        $hoje = new \DateTime();
        $diferenca = $hoje->diff($this->dataNascimento);
        return $diferenca->y;
    }

    /**
     * Valida os dados do animal
    */
    public function validar(): bool {
        // Valida brinco
        if ($this->brinco <= 0) {
            throw new \InvalidArgumentException("Brinco deve ser um número positivo");
        }
        
        // Valida nome
        if (empty(trim($this->nome))) {
            throw new \InvalidArgumentException("Nome é obrigatório");
        }
        
        // Valida sexo
        $sexoUpper = strtoupper($this->sexo);
        if (!in_array($sexoUpper, ['M', 'F'])) {
            throw new \InvalidArgumentException("Sexo deve ser 'M' (Macho) ou 'F' (Fêmea)");
        }
        
        // Valida raça
        if (empty(trim($this->raca))) {
            throw new \InvalidArgumentException("Raça é obrigatória");
        }
        
        // Valida peso
        if ($this->peso < 0) {
            throw new \InvalidArgumentException("Peso não pode ser negativo");
        }
        
        // Valida data de nascimento (não pode ser no futuro)
        $hoje = new \DateTime();
        if ($this->dataNascimento > $hoje) {
            throw new \InvalidArgumentException("Data de nascimento não pode ser no futuro");
        }
        
        $this->registrarLog("Animal {$this->brinco} validado com sucesso");
        return true;
    }

    /**
     * Determina a categoria do animal baseado na idade e sexo
    */     
    public function getCategoria(): string {
        $idade = $this->getIdade();
        
        if ($idade < 1) {
            return $this->isFemea() ? "Bezerra" : "Bezerro";
        } elseif ($idade < 2) {
            return $this->isFemea() ? "Novilha" : "Novilho";
        } else {
            return $this->isFemea() ? "Vaca Adulta" : "Touro Adulto";
        }
    }

    /**
     * Exporta os dados do animal para JSON
    */     
    public function exportar(): string {
        $dados = $this->toArray();
        return json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Converte o animal para array
    */     
    public function toArray(): array {
        return [
            'brinco' => $this->brinco,
            'nome' => $this->nome,
            'data_nascimento' => $this->dataNascimento->format('Y-m-d'),
            'sexo' => $this->sexo,
            'raca' => $this->raca,
            'brinco_mae' => $this->brincoMae,
            'brinco_pai' => $this->brincoPai,
            'peso' => $this->peso,
            'idade' => $this->getIdade(),
            'categoria' => $this->getCategoria(),
            'eh_femea' => $this->isFemea()
        ];
    }

    // ==================================================
    // MÉTODOS GETTERS E SETTERS
    // ==================================================

    public function getNome(): string {
        return $this->nome;
    }

    public function setNome(string $nome): void {
        $nomeAntigo = $this->nome;
        $this->nome = $nome;
        $this->registrarLog("Nome do animal {$this->brinco} alterado de '{$nomeAntigo}' para '{$nome}'");
    }

    public function getPeso(): float {
        return $this->peso;
    }

    public function setPeso(float $peso): void {
        $pesoAntigo = $this->peso;
        $this->peso = $peso;
        $this->registrarLog("Peso do animal {$this->brinco} alterado de {$pesoAntigo}kg para {$peso}kg");
    }

    public function getRaca(): string {
        return $this->raca;
    }

    public function setRaca(string $raca): void {
        $racaAntiga = $this->raca;
        $this->raca = $raca;
        $this->registrarLog("Raça do animal {$this->brinco} alterada de '{$racaAntiga}' para '{$raca}'");
    }

    /**
     * Método para atualizar múltiplas propriedades
    */     
    public function atualizar(array $dados): void {
        $alteracoes = [];
        
        foreach ($dados as $propriedade => $valor) {
            if (property_exists($this, $propriedade) && $this->$propriedade !== $valor) {
                $alteracoes[$propriedade] = [
                    'de' => $this->$propriedade,
                    'para' => $valor
                ];
                $this->$propriedade = $valor;
            }
        }
        
        if (!empty($alteracoes)) {
            $this->registrarLog("Animal {$this->brinco} atualizado: " . json_encode($alteracoes));
        }
    }

    /**
     * Retorna informações resumidas do animal
    */     
    public function getResumo(): string {
        return sprintf(
            "Brinco: %d | Nome: %s | Idade: %d anos | Categoria: %s | Peso: %.2f kg",
            $this->brinco,
            $this->nome,
            $this->getIdade(),
            $this->getCategoria(),
            $this->peso
        );
    }

    /**
     * Método mágico para conversão em string
    */     
    public function __toString(): string {
        return $this->getResumo();
    }

    /**
     * Método para verificar se o animal pode reproduzir
    */     
    public function podeReproduzir(): bool {
        $idade = $this->getIdade();
        
        if ($this->isFemea()) {
            return $idade >= 2 && $idade <= 12; // Vacas geralmente reproduzem entre 2-12 anos
        } else {
            return $idade >= 3 && $idade <= 10; // Touros geralmente entre 3-10 anos
        }
    }

    /**
     * Método estático para criar animal a partir de array
    */     
    public static function fromArray(array $dados): Animal {
        return new Animal(
            $dados['brinco'] ?? 0,
            $dados['nome'] ?? '',
            new \DateTime($dados['data_nascimento'] ?? 'now'),
            $dados['sexo'] ?? 'M',
            $dados['raca'] ?? '',
            $dados['brinco_mae'] ?? 0,
            $dados['brinco_pai'] ?? 0,
            $dados['peso'] ?? 0.0
        );
    }
}
?>
