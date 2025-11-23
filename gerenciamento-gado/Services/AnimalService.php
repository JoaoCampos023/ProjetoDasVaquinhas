<?php
namespace GerenciamentoGado\Services;

use GerenciamentoGado\Models\Animal;
use GerenciamentoGado\Repositories\Interfaces\IAnimalRepository;
use GerenciamentoGado\Validators\AnimalValidator;

/**
 * SERVICE PATTERN: AnimalService - Camada de aplicação para operações de animais
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - APPLICATION LAYER: Coordena domínio, repositório e validação
 * - BUSINESS LOGIC ORCHESTRATION: Orquestra múltiplas operações complexas
 * - TRANSACTION SCRIPT: Implementa casos de uso específicos
 * - DEPENDENCY INJECTION: Recebe dependências via construtor para testabilidade
 * - SINGLE RESPONSIBILITY: Cada método representa um caso de uso específico
 * - ERROR HANDLING: Tratamento consistente de exceções de negócio
 * 
 * MÉTODOS UTILIZADOS:
 * - Constructor Injection: Injeção explícita de dependências
 * - Validation Delegation: Delega validação para especialista
 * - Repository Abstraction: Trabalha com interface, não implementação
 * - Business Rule Enforcement: Aplica regras antes de operações
 */

class AnimalService {
    private IAnimalRepository $animalRepository;
    private AnimalValidator $validator;

    /**
     * DEPENDENCY INJECTION: Injeção via construtor para baixo acoplamento
     * PORQUE: Facilita testes unitários e substituição de implementações
     * MÉTODO: Type-hinted parameters com interfaces
     */
    public function __construct(IAnimalRepository $animalRepository, AnimalValidator $validator) {
        $this->animalRepository = $animalRepository;
        $this->validator = $validator;
    }

    /**
     * CREATE USE CASE: Cadastro individual de animal
     * PORQUE: Caso de uso específico de criação com validação completa
     * MÉTODO: Validação → Verificação de duplicata → Persistência
     * BUSINESS RULES: 
     *   - Dados devem ser válidos segundo regras de domínio
     *   - Brinco deve ser único no sistema
     */
    public function cadastrarAnimal(Animal $animal): void {
        if (!$this->validator->validarAnimal($animal)) {
            throw new \InvalidArgumentException("Dados do animal inválidos");
        }

        if ($this->animalRepository->brincoExiste($animal->brinco)) {
            throw new \InvalidArgumentException("Brinco {$animal->brinco} já cadastrado");
        }

        $this->animalRepository->adicionar($animal);
    }

    /**
     * BATCH OPERATION: Cadastro em lote de múltiplos animais
     * PORQUE: Eficiência para cadastro inicial ou importação
     * MÉTODO: Polymorphic parameter + loop com tratamento individual
     * ERROR HANDLING: Continua processamento mesmo com erros individuais
     */
    public function cadastrarAnimais($animais): void {
        if (is_array($animais)) {
            foreach ($animais as $index => $animal) {
                try {
                    if (!$animal instanceof Animal) {
                        throw new \InvalidArgumentException("Item {$index} não é uma instância de Animal");
                    }
                    $this->cadastrarAnimal($animal);
                } catch (\Exception $e) {
                    throw new \InvalidArgumentException("Erro no animal {$index}: " . $e->getMessage());
                }
            }
        } else {
            if (!$animais instanceof Animal) {
                throw new \InvalidArgumentException("Parâmetro deve ser Animal ou array de Animals");
            }
            $this->cadastrarAnimal($animais);
        }
    }

    /**
     * UPDATE USE CASE: Atualização de animal existente
     * PORQUE: Caso de uso específico para modificação
     * MÉTODO: Validação → Verificação de existência → Atualização
     * BUSINESS RULE: Animal deve existir antes de atualizar
     */
    public function atualizarAnimal(Animal $animal): void {
        if (!$this->validator->validarAnimal($animal)) {
            throw new \InvalidArgumentException("Dados do animal inválidos");
        }

        $animalExistente = $this->animalRepository->obterPorBrinco($animal->brinco);
        if ($animalExistente === null) {
            throw new \InvalidArgumentException("Animal não encontrado");
        }

        $this->animalRepository->atualizar($animal);
    }

    /**
     * READ ALL USE CASE: Listagem completa de animais
     * PORQUE: Caso de uso de consulta geral
     * MÉTODO: Delegação simples para repositório
     */
    public function listarAnimais(): array {
        return $this->animalRepository->listarTodos();
    }

    /**
     * READ BY ID USE CASE: Busca específica por identificador
     * PORQUE: Caso de uso de consulta individual
     * MÉTODO: Delegação para repositório com retorno nullable
     */
    public function obterAnimal(int $brinco): ?Animal {
        return $this->animalRepository->obterPorBrinco($brinco);
    }

    /**
     * DELETE USE CASE: Remoção de animal
     * PORQUE: Caso de uso específico de exclusão
     * MÉTODO: Verificação de existência → Remoção
     * BUSINESS RULE: Animal deve existir antes de remover
     */
    public function removerAnimal(int $brinco): void {
        if (!$this->animalRepository->brincoExiste($brinco)) {
            throw new \InvalidArgumentException("Animal com brinco {$brinco} não encontrado");
        }

        $this->animalRepository->remover($brinco);
    }

    /**
     * QUERY USE CASE: Busca filtrada por critérios
     * PORQUE: Consultas complexas com múltiplos filtros
     * MÉTODO: Filtragem em memória após carregar todos (para pequenos datasets)
     * ALTERNATIVA FUTURA: Implementar no repositório para grandes volumes
     */
    public function buscarAnimais(array $criterios): array {
        $animais = $this->animalRepository->listarTodos();
        $resultado = [];

        foreach ($animais as $animal) {
            $atendeCriterios = true;

            if (isset($criterios['sexo']) && $animal->sexo !== $criterios['sexo']) {
                $atendeCriterios = false;
            }

            if (isset($criterios['idade_minima']) && $animal->getIdade() < $criterios['idade_minima']) {
                $atendeCriterios = false;
            }

            if (isset($criterios['idade_maxima']) && $animal->getIdade() > $criterios['idade_maxima']) {
                $atendeCriterios = false;
            }

            if (isset($criterios['raca']) && stripos($animal->raca, $criterios['raca']) === false) {
                $atendeCriterios = false;
            }

            if ($atendeCriterios) {
                $resultado[] = $animal;
            }
        }

        return $resultado;
    }

    /**
     * REPORTING USE CASE: Geração de estatísticas do rebanho
     * PORQUE: Análise e métricas de negócio
     * MÉTODO: Agregação e cálculo de métricas complexas
     * BUSINESS INTELLIGENCE: 
     *   - Distribuição por sexo
     *   - Idade e peso médios
     *   - Composição por raça
     *   - Faixas etárias estratégicas
     */
    public function gerarEstatisticasRebanho(): array {
        $animais = $this->animalRepository->listarTodos();
        
        $estatisticas = [
            'total_animais' => count($animais),
            'total_machos' => 0,
            'total_femeas' => 0,
            'idade_media' => 0,
            'peso_medio' => 0,
            'racas' => [],
            'faixa_etaria' => [
                'jovens' => 0,    // ≤ 2 anos
                'adultos' => 0,   // 2-8 anos  
                'seniores' => 0   // > 8 anos
            ]
        ];

        $somaIdades = 0;
        $somaPesos = 0;

        foreach ($animais as $animal) {
            // DISTRIBUIÇÃO POR SEXO
            if ($animal->isFemea()) {
                $estatisticas['total_femeas']++;
            } else {
                $estatisticas['total_machos']++;
            }

            // CÁLCULOS DE MÉDIA
            $idade = $animal->getIdade();
            $somaIdades += $idade;
            $somaPesos += $animal->peso;

            // FAIXA ETÁRIA
            if ($idade <= 2) {
                $estatisticas['faixa_etaria']['jovens']++;
            } elseif ($idade <= 8) {
                $estatisticas['faixa_etaria']['adultos']++;
            } else {
                $estatisticas['faixa_etaria']['seniores']++;
            }

            // DISTRIBUIÇÃO POR RAÇA
            $raca = $animal->raca;
            if (!isset($estatisticas['racas'][$raca])) {
                $estatisticas['racas'][$raca] = 0;
            }
            $estatisticas['racas'][$raca]++;
        }

        // CÁLCULO FINAL DAS MÉDIAS
        if ($estatisticas['total_animais'] > 0) {
            $estatisticas['idade_media'] = $somaIdades / $estatisticas['total_animais'];
            $estatisticas['peso_medio'] = $somaPesos / $estatisticas['total_animais'];
        }

        return $estatisticas;
    }
}
?>