<?php
namespace GerenciamentoGado\Validators;

use GerenciamentoGado\Models\Animal;

/**
 * VALIDATOR PATTERN: AnimalValidator - Centraliza regras de validação de animais
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - SEPARATION OF CONCERNS: Isola lógica de validação da lógica de negócio dos modelos
 * - SINGLE RESPONSIBILITY: Classe dedicada apenas à validação, seguindo princípio SOLID
 * - REUSABILITY: Validação pode ser reutilizada em diferentes contextos (formulários, APIs, etc.)
 * - BUSINESS RULES ENCAPSULATION: Centraliza regras complexas de domínio em um único local
 * - TESTABILITY: Fácil de testar isoladamente sem dependências complexas
 * - DOMAIN-SPECIFIC VALIDATION: Regras específicas do domínio pecuário (idade produtiva, reprodução)
 * 
 * MÉTODOS UTILIZADOS:
 * - Constructor Injection: Possibilidade de futuras dependências
 * - Exception-based Validation: Fail-fast com mensagens específicas
 * - Domain Logic: Validações baseadas em conhecimento de negócio
 * - Type Safety: Type hints e verificações de tipo
 */

class AnimalValidator {
    
    /**
     * CONSTRUCTOR: Vazio para simplicidade atual
     * PORQUE: Preparado para futura injeção de dependências (repositórios, configurações)
     * MÉTODO: Design aberto para extensão futura
     */
    public function __construct() {
        // Construtor vazio - preparado para futuras dependências
    }

    /**
     * CORE VALIDATION: Validação completa dos dados básicos do animal
     * PORQUE: Garantir integridade dos dados antes de persistência
     * MÉTODO: Fail-fast com exceções específicas para cada violação
     * BUSINESS RULES: 
     *   - Dados obrigatórios não podem ser vazios
     *   - Restrições temporais (data não pode ser futura)
     *   - Valores numéricos dentro de ranges válidos
     *   - Regras de relacionamento familiar (pais ≠ filho)
     */
    public function validarAnimal(Animal $animal): bool {
        // VALIDAÇÃO DE DADOS OBRIGATÓRIOS
        if (empty($animal->nome)) {
            throw new \InvalidArgumentException("Nome do animal é obrigatório.");
        }

        // VALIDAÇÃO DE IDENTIFICADOR ÚNICO
        if ($animal->brinco <= 0) {
            throw new \InvalidArgumentException("Brinco deve ser maior que zero.");
        }

        // VALIDAÇÃO TEMPORAL - REGRA DE NEGÓCIO
        if ($animal->dataNascimento > new \DateTime()) {
            throw new \InvalidArgumentException("Data de nascimento não pode ser no futuro.");
        }

        // VALIDAÇÃO DE DOMÍNIO RESTRITO - apenas M ou F permitidos
        if (empty($animal->sexo) || ($animal->sexo !== 'M' && $animal->sexo !== 'F')) {
            throw new \InvalidArgumentException("Sexo deve ser 'M' (Macho) ou 'F' (Fêmea).");
        }

        // VALIDAÇÃO DE DADO CATEGÓRICO OBRIGATÓRIO
        if (empty($animal->raca)) {
            throw new \InvalidArgumentException("Raça é obrigatória.");
        }

        // VALIDAÇÃO DE VALOR FÍSICO (peso deve ser positivo)
        if ($animal->peso <= 0) {
            throw new \InvalidArgumentException("Peso deve ser maior que zero.");
        }

        // VALIDAÇÃO DE RELACIONAMENTOS - brincos dos pais
        if ($animal->brincoMae < 0 || $animal->brincoPai < 0) {
            throw new \InvalidArgumentException("Brincos dos pais não podem ser negativos.");
        }

        // REGRA DE NEGÓCIO: Prevenção de autorrelacionamento
        if ($animal->brinco == $animal->brincoMae || $animal->brinco == $animal->brincoPai) {
            throw new \InvalidArgumentException("Animal não pode ter o mesmo brinco que seus pais.");
        }

        // REGRA DE NEGÓCIO: Prevenção de relacionamento inválido entre pais
        if ($animal->brincoMae > 0 && $animal->brincoPai > 0 && $animal->brincoMae == $animal->brincoPai) {
            throw new \InvalidArgumentException("Mãe e pai não podem ter o mesmo brinco.");
        }

        return true;
    }

    /**
     * DOMAIN-SPECIFIC VALIDATION: Valida se animal está em idade produtiva
     * PORQUE: Regra de negócio específica para fêmeas em produção de leite
     * MÉTODO: Baseado em idade calculada e sexo do animal
     * BUSINESS RULE: Fêmeas entre 2 e 15 anos consideradas produtivas
     * USO: Decisão para inclusão em rebanho produtivo
     */
    public function validarIdadeProdutiva(Animal $animal): bool {
        if (!$animal->isFemea()) {
            return false; // Apenas fêmeas são produtivas para leite
        }
        $idade = $animal->getIdade();
        return $idade >= 2 && $idade <= 15; // Idade produtiva em anos
    }

    /**
     * DOMAIN-SPECIFIC VALIDATION: Valida se animal está apto para reprodução
     * PORQUE: Regras diferentes para machos e fêmeas em termos de reprodução
     * MÉTODO: Idade em meses com ranges específicos por sexo
     * BUSINESS RULES:
     *   - Fêmeas: 15 a 120 meses (1.25 a 10 anos)
     *   - Machos: 24 a 96 meses (2 a 8 anos)
     * USO: Programa de reprodução e cruzamento
     */
    public function validarParaReproducao(Animal $animal): bool {
        $idade = $animal->getIdade();
        
        if ($animal->isFemea()) {
            return $idade >= 15 && $idade <= 120; // Idade em meses para fêmeas
        } else {
            return $idade >= 24 && $idade <= 96; // Idade em meses para machos
        }
    }
}
?>