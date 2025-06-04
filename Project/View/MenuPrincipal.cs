using System;
using System.Collections.Generic;
using System.Globalization;
using System.Linq;
using GerenciamentoGado.Models;
using GerenciamentoGado.Services;

namespace GerenciamentoGado.Views
{
    public class MenuPrincipal
    {
        private readonly AnimalService _animalService;
        private readonly ProducaoLeiteService _producaoService;

        public MenuPrincipal(AnimalService animalService, ProducaoLeiteService producaoService)
        {
            _animalService = animalService;
            _producaoService = producaoService;
        }

        public void ExibirMenu()
        {
            while (true)
            {
                Console.Clear();
                Console.WriteLine("=== SISTEMA DE GERENCIAMENTO DE GADO ===");
                Console.WriteLine("1. Cadastrar Animal");
                Console.WriteLine("2. Listar Animais");
                Console.WriteLine("3. Editar Animal");
                Console.WriteLine("4. Remover Animal");
                Console.WriteLine("5. Registrar Produção de Leite");
                Console.WriteLine("6. Visualizar Produção");
                Console.WriteLine("7. Relatórios");
                Console.WriteLine("0. Sair");
                Console.Write("\nEscolha uma opção: ");

                var opcao = Console.ReadLine();
                Console.Clear();

                switch (opcao)
                {
                    case "1":
                        CadastrarAnimal();
                        break;
                    case "2":
                        ListarAnimais();
                        break;
                    case "3":
                        EditarAnimal();
                        break;
                    case "4":
                        RemoverAnimal();
                        break;
                    case "5":
                        RegistrarProducaoLeite();
                        break;
                    case "6":
                        VisualizarProducao();
                        break;
                    case "7":
                        ExibirRelatorios();
                        break;
                    case "0":
                        return;
                    default:
                        Console.WriteLine("Opção inválida!");
                        break;
                }

                Console.WriteLine("\nPressione qualquer tecla para continuar...");
                Console.ReadKey();
            }
        }

        private void CadastrarAnimal()
        {
            Console.WriteLine("=== CADASTRAR ANIMAL ===");

            try
            {
                Console.Write("Número do Brinco: ");
                int brinco = int.Parse(Console.ReadLine());

                Console.Write("Nome: ");
                string nome = Console.ReadLine();

                Console.Write("Data de Nascimento (dd/MM/yyyy): ");
                DateTime dataNasc = DateTime.ParseExact(Console.ReadLine(), "dd/MM/yyyy", CultureInfo.InvariantCulture);

                Console.Write("Sexo (M/F): ");
                string sexo = Console.ReadLine().ToUpper();
                if (sexo != "M" && sexo != "F") // Validação imediata no input
                    throw new ArgumentException("Sexo deve ser 'M' (Macho) ou 'F' (Fêmea).");

                Console.Write("Raça: ");
                string raca = Console.ReadLine();

                Console.Write("Peso (kg): ");
                double peso = double.Parse(Console.ReadLine());

                Console.Write("Brinco da Mãe (0 se não conhecido): ");
                int brincoMae = int.Parse(Console.ReadLine());

                Console.Write("Brinco do Pai (0 se não conhecido): ");
                int brincoPai = int.Parse(Console.ReadLine());

                var animal = new Animal(brinco, nome, dataNasc, sexo, raca, brincoMae, brincoPai, peso);
                _animalService.CadastrarAnimal(animal);

                Console.WriteLine("\nAnimal cadastrado com sucesso!");
            }
            catch (ArgumentException ex)
            {
                Console.WriteLine($"\nErro: {ex.Message}");
            }
            catch (FormatException)
            {
                Console.WriteLine("\nErro: Formato inválido (ex: data deve ser dd/MM/yyyy, peso deve ser número).");
            }
            catch (Exception ex)
            {
                Console.WriteLine($"\nErro inesperado: {ex.Message}");
            }
        }

        private void ListarAnimais()
        {
            Console.WriteLine("=== LISTA DE ANIMAIS ===");
            var animais = _animalService.ListarAnimais();

            if (!animais.Any())
            {
                Console.WriteLine("Nenhum animal cadastrado.");
                return;
            }

            foreach (var animal in animais)
            {
                Console.WriteLine($"\nBrinco: {animal.Brinco}");
                Console.WriteLine($"Nome: {animal.Nome}");
                Console.WriteLine($"Nascimento: {animal.DataNascimento:dd/MM/yyyy}");
                Console.WriteLine($"Sexo: {animal.Sexo}");
                Console.WriteLine($"Raça: {animal.Raca}");
                Console.WriteLine($"Peso: {animal.Peso} kg");
                Console.WriteLine($"Mãe: {animal.BrincoMae}");
                Console.WriteLine($"Pai: {animal.BrincoPai}");
                Console.WriteLine("---------------------");
            }
        }

        private void EditarAnimal()
        {
            Console.WriteLine("=== EDITAR ANIMAL ===");
            
            Console.Write("Digite o brinco do animal a editar: ");
            int brinco = int.Parse(Console.ReadLine());

            var animal = _animalService.ObterAnimal(brinco);
            if (animal == null)
            {
                Console.WriteLine("Animal não encontrado!");
                return;
            }

            try
            {
                Console.WriteLine("\nDeixe em branco para manter o valor atual.");

                Console.Write($"Nome ({animal.Nome}): ");
                string nome = Console.ReadLine();
                if (!string.IsNullOrWhiteSpace(nome))
                    animal.Nome = nome;

                Console.Write($"Data Nascimento ({animal.DataNascimento:dd/MM/yyyy}): ");
                string dataStr = Console.ReadLine();
                if (!string.IsNullOrWhiteSpace(dataStr))
                    animal.DataNascimento = DateTime.ParseExact(dataStr, "dd/MM/yyyy", CultureInfo.InvariantCulture);

                Console.Write($"Sexo ({animal.Sexo}): ");
                string sexo = Console.ReadLine();
                if (!string.IsNullOrWhiteSpace(sexo))
                    animal.Sexo = sexo.ToUpper();

                Console.Write($"Raça ({animal.Raca}): ");
                string raca = Console.ReadLine();
                if (!string.IsNullOrWhiteSpace(raca))
                    animal.Raca = raca;

                Console.Write($"Peso ({animal.Peso} kg): ");
                string pesoStr = Console.ReadLine();
                if (!string.IsNullOrWhiteSpace(pesoStr))
                    animal.Peso = double.Parse(pesoStr);

                Console.Write($"Brinco Mãe ({animal.BrincoMae}): ");
                string brincoMaeStr = Console.ReadLine();
                if (!string.IsNullOrWhiteSpace(brincoMaeStr))
                    animal.BrincoMae = int.Parse(brincoMaeStr);

                Console.Write($"Brinco Pai ({animal.BrincoPai}): ");
                string brincoPaiStr = Console.ReadLine();
                if (!string.IsNullOrWhiteSpace(brincoPaiStr))
                    animal.BrincoPai = int.Parse(brincoPaiStr);

                _animalService.AtualizarAnimal(animal);
                Console.WriteLine("\nAnimal atualizado com sucesso!");
            }
            catch (Exception ex)
            {
                Console.WriteLine($"\nErro: {ex.Message}");
            }
        }

        private void RemoverAnimal()
        {
            Console.WriteLine("=== REMOVER ANIMAL ===");
            
            Console.Write("Digite o brinco do animal a remover: ");
            int brinco = int.Parse(Console.ReadLine());

            var animal = _animalService.ObterAnimal(brinco);
            if (animal == null)
            {
                Console.WriteLine("Animal não encontrado!");
                return;
            }

            Console.WriteLine($"\nConfirmar remoção do animal {animal.Nome} (brinco: {animal.Brinco})? (S/N)");
            if (Console.ReadLine().ToUpper() == "S")
            {
                _animalService.RemoverAnimal(brinco);
                Console.WriteLine("Animal removido com sucesso!");
            }
            else
            {
                Console.WriteLine("Operação cancelada.");
            }
        }

        private void RegistrarProducaoLeite()
        {
            Console.WriteLine("=== REGISTRAR PRODUÇÃO DE LEITE ===");
            
            Console.Write("Brinco do Animal: ");
            int brinco = int.Parse(Console.ReadLine());

            var animal = _animalService.ObterAnimal(brinco);
            if (animal == null)
            {
                Console.WriteLine("Animal não encontrado!");
                return;
            }

            try
            {
                Console.Write("Data da Produção (dd/MM/yyyy) [hoje]: ");
                string dataStr = Console.ReadLine();
                DateTime data = string.IsNullOrWhiteSpace(dataStr) 
                    ? DateTime.Today 
                    : DateTime.ParseExact(dataStr, "dd/MM/yyyy", CultureInfo.InvariantCulture);

                Console.Write("Quantidade manhã (litros): ");
                double qtdManha = double.Parse(Console.ReadLine());

                Console.Write("Quantidade tarde (litros): ");
                double qtdTarde = double.Parse(Console.ReadLine());

                Console.Write("Observações: ");
                string obs = Console.ReadLine();

                var producao = new ProducaoLeite(brinco, data, qtdManha, qtdTarde, obs);
                _producaoService.RegistrarProducao(producao);

                Console.WriteLine($"\nProdução registrada: {producao.TotalDia} litros");
            }
            catch (Exception ex)
            {
                Console.WriteLine($"\nErro: {ex.Message}");
            }
        }

        private void VisualizarProducao()
        {
            Console.WriteLine("=== VISUALIZAR PRODUÇÃO ===");
            Console.WriteLine("1. Por animal específico");
            Console.WriteLine("2. Todas as produções");
            Console.Write("\nEscolha: ");
            
            string opcao = Console.ReadLine();
            Console.Clear();

            switch (opcao)
            {
                case "1":
                    Console.Write("Brinco do Animal: ");
                    int brinco = int.Parse(Console.ReadLine());
                    var producoes = _producaoService.ObterProducoesPorAnimal(brinco);
                    ExibirProducoes(producoes, $"Produção do Animal {brinco}");
                    break;
                
                case "2":
                    var todasProducoes = _producaoService.ObterTodasProducoes();
                    ExibirProducoes(todasProducoes, "Todas as Produções");
                    break;
                
                default:
                    Console.WriteLine("Opção inválida!");
                    break;
            }
        }

        private void ExibirProducoes(List<ProducaoLeite> producoes, string titulo)
        {
            Console.WriteLine($"=== {titulo.ToUpper()} ===");
            
            if (!producoes.Any())
            {
                Console.WriteLine("Nenhuma produção registrada.");
                return;
            }

            Console.WriteLine("Data       | Manhã (L) | Tarde (L) | Total (L) | Observações");
            Console.WriteLine("------------------------------------------------------------");

            foreach (var p in producoes)
            {
                Console.WriteLine($"{p.DataProducao:dd/MM/yyyy} | {p.QuantidadeManha,8:F2} | {p.QuantidadeTarde,8:F2} | {p.TotalDia,8:F2} | {p.Observacoes}");
            }

            Console.WriteLine($"\nTotal geral: {producoes.Sum(p => p.TotalDia):F2} litros");
        }

        private void ExibirRelatorios()
        {
            Console.WriteLine("=== RELATÓRIOS ===");
            Console.WriteLine("1. Produção por período");
            Console.WriteLine("2. Total de produção por animal");
            Console.Write("\nEscolha: ");
            
            string opcao = Console.ReadLine();
            Console.Clear();

            switch (opcao)
            {
                case "1":
                    Console.Write("Data inicial (dd/MM/yyyy): ");
                    DateTime inicio = DateTime.ParseExact(Console.ReadLine(), "dd/MM/yyyy", CultureInfo.InvariantCulture);

                    Console.Write("Data final (dd/MM/yyyy): ");
                    DateTime fim = DateTime.ParseExact(Console.ReadLine(), "dd/MM/yyyy", CultureInfo.InvariantCulture);

                    var producoesPeriodo = _producaoService.ObterProducoesPorPeriodo(inicio, fim);
                    ExibirProducoes(producoesPeriodo, $"Produção de {inicio:dd/MM/yyyy} a {fim:dd/MM/yyyy}");
                    break;
                
                case "2":
                    var producaoPorAnimal = _producaoService.CalcularTotalProducaoPorAnimal();
                    
                    Console.WriteLine("=== TOTAL DE PRODUÇÃO POR ANIMAL ===");
                    Console.WriteLine("Brinco | Nome                | Total (L)");
                    Console.WriteLine("-------------------------------------");

                    foreach (var item in producaoPorAnimal)
                    {
                        var animal = _animalService.ObterAnimal(item.Key);
                        string nome = animal?.Nome ?? "Desconhecido";
                        Console.WriteLine($"{item.Key,6} | {nome,-20} | {item.Value,8:F2}");
                    }
                    break;
                
                default:
                    Console.WriteLine("Opção inválida!");
                    break;
            }
        }
    }
}