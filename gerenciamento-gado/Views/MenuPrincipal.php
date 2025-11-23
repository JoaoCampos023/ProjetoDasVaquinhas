<?php
namespace GerenciamentoGado\Views;

use GerenciamentoGado\Services\AnimalService;
use GerenciamentoGado\Services\ProducaoLeiteService;
use GerenciamentoGado\Models\Animal;
use GerenciamentoGado\Models\ProducaoLeite;

class MenuPrincipal {
    private AnimalService $animalService;
    private ProducaoLeiteService $producaoService;

    public function __construct(AnimalService $animalService, ProducaoLeiteService $producaoService) {
        $this->animalService = $animalService;
        $this->producaoService = $producaoService;
    }

    public function exibirMenu(): void {
        while (true) {
            system('clear');
            echo "=== SISTEMA DE GERENCIAMENTO DE GADO ===\n";
            echo "1. Cadastrar Animal\n";
            echo "2. Listar Animais\n";
            echo "3. Editar Animal\n";
            echo "4. Remover Animal\n";
            echo "5. Registrar Produção de Leite\n";
            echo "6. Visualizar Produção\n";
            echo "7. Relatórios\n";
            echo "0. Sair\n";
            echo "\nEscolha uma opção: ";

            $opcao = trim(fgets(STDIN));
            system('clear');

            switch ($opcao) {
                case "1":
                    $this->cadastrarAnimal();
                    break;
                case "2":
                    $this->listarAnimais();
                    break;
                case "3":
                    $this->editarAnimal();
                    break;
                case "4":
                    $this->removerAnimal();
                    break;
                case "5":
                    $this->registrarProducaoLeite();
                    break;
                case "6":
                    $this->visualizarProducao();
                    break;
                case "7":
                    $this->exibirRelatorios();
                    break;
                case "0":
                    return;
                default:
                    echo "Opção inválida!\n";
                    break;
            }

            echo "\nPressione Enter para continuar...";
            fgets(STDIN);
        }
    }

    private function cadastrarAnimal(): void {
        echo "=== CADASTRAR ANIMAL ===\n";

        try {
            echo "Número do Brinco: ";
            $brinco = intval(trim(fgets(STDIN)));

            echo "Nome: ";
            $nome = trim(fgets(STDIN));

            echo "Data de Nascimento (dd/mm/aaaa): ";
            $dataNasc = \DateTime::createFromFormat('d/m/Y', trim(fgets(STDIN)));

            echo "Sexo (M/F): ";
            $sexo = strtoupper(trim(fgets(STDIN)));
            if ($sexo !== 'M' && $sexo !== 'F') {
                throw new \InvalidArgumentException("Sexo deve ser 'M' (Macho) ou 'F' (Fêmea).");
            }

            echo "Raça: ";
            $raca = trim(fgets(STDIN));

            echo "Peso (kg): ";
            $peso = floatval(trim(fgets(STDIN)));

            echo "Brinco da Mãe (0 se não conhecido): ";
            $brincoMae = intval(trim(fgets(STDIN)));

            echo "Brinco do Pai (0 se não conhecido): ";
            $brincoPai = intval(trim(fgets(STDIN)));

            $animal = new Animal($brinco, $nome, $dataNasc, $sexo, $raca, $brincoMae, $brincoPai, $peso);
            $this->animalService->cadastrarAnimal($animal);

            echo "\nAnimal cadastrado com sucesso!\n";
        } catch (\Exception $ex) {
            echo "\nErro: " . $ex->getMessage() . "\n";
        }
    }

    private function listarAnimais(): void {
        echo "=== LISTA DE ANIMAIS ===\n";
        $animais = $this->animalService->listarAnimais();

        if (empty($animais)) {
            echo "Nenhum animal cadastrado.\n";
            return;
        }

        foreach ($animais as $animal) {
            echo "\nBrinco: " . $animal->brinco . "\n";
            echo "Nome: " . $animal->nome . "\n";
            echo "Nascimento: " . $animal->dataNascimento->format('d/m/Y') . "\n";
            echo "Sexo: " . $animal->sexo . "\n";
            echo "Raça: " . $animal->raca . "\n";
            echo "Peso: " . $animal->peso . " kg\n";
            echo "Mãe: " . $animal->brincoMae . "\n";
            echo "Pai: " . $animal->brincoPai . "\n";
            echo "---------------------" . "\n";
        }
    }

    private function editarAnimal(): void {
        echo "=== EDITAR ANIMAL ===\n";
        
        echo "Digite o brinco do animal a editar: ";
        $brinco = intval(trim(fgets(STDIN)));

        $animal = $this->animalService->obterAnimal($brinco);
        if ($animal === null) {
            echo "Animal não encontrado!\n";
            return;
        }

        try {
            echo "\nDeixe em branco para manter o valor atual.\n";

            echo "Nome ({$animal->nome}): ";
            $nome = trim(fgets(STDIN));
            if (!empty($nome)) {
                $animal->nome = $nome;
            }

            echo "Data Nascimento (" . $animal->dataNascimento->format('d/m/Y') . "): ";
            $dataStr = trim(fgets(STDIN));
            if (!empty($dataStr)) {
                $animal->dataNascimento = \DateTime::createFromFormat('d/m/Y', $dataStr);
            }

            echo "Sexo ({$animal->sexo}): ";
            $sexo = trim(fgets(STDIN));
            if (!empty($sexo)) {
                $animal->sexo = strtoupper($sexo);
            }

            echo "Raça ({$animal->raca}): ";
            $raca = trim(fgets(STDIN));
            if (!empty($raca)) {
                $animal->raca = $raca;
            }

            echo "Peso ({$animal->peso} kg): ";
            $pesoStr = trim(fgets(STDIN));
            if (!empty($pesoStr)) {
                $animal->peso = floatval($pesoStr);
            }

            echo "Brinco Mãe ({$animal->brincoMae}): ";
            $brincoMaeStr = trim(fgets(STDIN));
            if (!empty($brincoMaeStr)) {
                $animal->brincoMae = intval($brincoMaeStr);
            }

            echo "Brinco Pai ({$animal->brincoPai}): ";
            $brincoPaiStr = trim(fgets(STDIN));
            if (!empty($brincoPaiStr)) {
                $animal->brincoPai = intval($brincoPaiStr);
            }

            $this->animalService->atualizarAnimal($animal);
            echo "\nAnimal atualizado com sucesso!\n";
        } catch (\Exception $ex) {
            echo "\nErro: " . $ex->getMessage() . "\n";
        }
    }

    private function removerAnimal(): void {
        echo "=== REMOVER ANIMAL ===\n";
        
        echo "Digite o brinco do animal a remover: ";
        $brinco = intval(trim(fgets(STDIN)));

        $animal = $this->animalService->obterAnimal($brinco);
        if ($animal === null) {
            echo "Animal não encontrado!\n";
            return;
        }

        echo "\nConfirmar remoção do animal {$animal->nome} (brinco: {$animal->brinco})? (S/N): ";
        if (strtoupper(trim(fgets(STDIN))) === 'S') {
            $this->animalService->removerAnimal($brinco);
            echo "Animal removido com sucesso!\n";
        } else {
            echo "Operação cancelada.\n";
        }
    }

    private function registrarProducaoLeite(): void {
        echo "=== REGISTRAR PRODUÇÃO DE LEITE ===\n";
        
        echo "Brinco do Animal: ";
        $brinco = intval(trim(fgets(STDIN)));

        $animal = $this->animalService->obterAnimal($brinco);
        if ($animal === null) {
            echo "Animal não encontrado!\n";
            return;
        }

        try {
            echo "Data da Produção (dd/mm/aaaa) [hoje]: ";
            $dataStr = trim(fgets(STDIN));
            $data = empty($dataStr) ? new \DateTime() : \DateTime::createFromFormat('d/m/Y', $dataStr);

            echo "Quantidade manhã (litros): ";
            $qtdManha = floatval(trim(fgets(STDIN)));

            echo "Quantidade tarde (litros): ";
            $qtdTarde = floatval(trim(fgets(STDIN)));

            echo "Observações: ";
            $obs = trim(fgets(STDIN));

            $producao = new ProducaoLeite($brinco, $data, $qtdManha, $qtdTarde, $obs);
            $this->producaoService->registrarProducao($producao);

            echo "\nProdução registrada: " . $producao->getTotalDia() . " litros\n";
        } catch (\Exception $ex) {
            echo "\nErro: " . $ex->getMessage() . "\n";
        }
    }

    private function visualizarProducao(): void {
        echo "=== VISUALIZAR PRODUÇÃO ===\n";
        echo "1. Por animal específico\n";
        echo "2. Todas as produções\n";
        echo "\nEscolha: ";
        
        $opcao = trim(fgets(STDIN));
        system('clear');

        switch ($opcao) {
            case "1":
                echo "Brinco do Animal: ";
                $brinco = intval(trim(fgets(STDIN)));
                $producoes = $this->producaoService->obterProducoesPorAnimal($brinco);
                $this->exibirProducoes($producoes, "Produção do Animal {$brinco}");
                break;
            
            case "2":
                $todasProducoes = $this->producaoService->obterTodasProducoes();
                $this->exibirProducoes($todasProducoes, "Todas as Produções");
                break;
            
            default:
                echo "Opção inválida!\n";
                break;
        }
    }

    private function exibirProducoes(array $producoes, string $titulo): void {
        echo "=== " . strtoupper($titulo) . " ===\n";
        
        if (empty($producoes)) {
            echo "Nenhuma produção registrada.\n";
            return;
        }

        echo "Data       | Manhã (L) | Tarde (L) | Total (L) | Observações\n";
        echo "------------------------------------------------------------\n";

        $totalGeral = 0;
        foreach ($producoes as $p) {
            $totalDia = $p->getTotalDia();
            $totalGeral += $totalDia;
            printf("%s | %8.2f | %8.2f | %8.2f | %s\n", 
                $p->dataProducao->format('d/m/Y'),
                $p->quantidadeManha,
                $p->quantidadeTarde,
                $totalDia,
                $p->observacoes
            );
        }

        echo "\nTotal geral: " . number_format($totalGeral, 2) . " litros\n";
    }

    private function exibirRelatorios(): void {
        echo "=== RELATÓRIOS ===\n";
        echo "1. Produção por período\n";
        echo "2. Total de produção por animal\n";
        echo "\nEscolha: ";
        
        $opcao = trim(fgets(STDIN));
        system('clear');

        switch ($opcao) {
            case "1":
                echo "Data inicial (dd/mm/aaaa): ";
                $inicio = \DateTime::createFromFormat('d/m/Y', trim(fgets(STDIN)));

                echo "Data final (dd/mm/aaaa): ";
                $fim = \DateTime::createFromFormat('d/m/Y', trim(fgets(STDIN)));

                $producoesPeriodo = $this->producaoService->obterProducoesPorPeriodo($inicio, $fim);
                $this->exibirProducoes($producoesPeriodo, "Produção de " . $inicio->format('d/m/Y') . " a " . $fim->format('d/m/Y'));
                break;
            
            case "2":
                $producaoPorAnimal = $this->producaoService->calcularTotalProducaoPorAnimal();
                
                echo "=== TOTAL DE PRODUÇÃO POR ANIMAL ===\n";
                echo "Brinco | Nome                | Total (L)\n";
                echo "-------------------------------------\n";

                foreach ($producaoPorAnimal as $brinco => $total) {
                    $animal = $this->animalService->obterAnimal($brinco);
                    $nome = $animal !== null ? $animal->nome : "Desconhecido";
                    printf("%6d | %-20s | %8.2f\n", $brinco, $nome, $total);
                }
                break;
            
            default:
                echo "Opção inválida!\n";
                break;
        }
    }
}
?>