using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;
using Project.Controller;
using Project.Repository;
using Project.View;


namespace Project.View
{
    public class CowView
    {
        private CowController controller = new();
        private CowValidator validator;
        private CowRepository cowRepository;

        public CowView()
        {
            // Inicializa o repositório e recebe os dados de todas as vacas cadastradas
            cowRepository = new CowRepository();
            // Passa as vacas cadastradas para o validador
            validator = new CowValidator(cowRepository.GetAll());
            this.Init();
        }

        private void Init()
        {
            bool exit = false;
            do
            {
                Console.Clear();
                string choice;
                Console.WriteLine("+---------------------------------------+");
                Console.WriteLine("|         ORDENHA SIMPLIFICADA          |");
                Console.WriteLine("|         PROJETO DAS VAQUINHAS         |");
                Console.WriteLine("+---------------------------------------+");
                Console.WriteLine("|           Gestão de Animais           |");
                Console.WriteLine("+---------------------------------------+");

                Console.WriteLine("1. Cadastro de Animal"); //RF001
                CowView.WriteRedText("2. Atualizar Animal");
                //Console.WriteLine("2. Atualizar Animal"); // RF002
                Console.WriteLine("3. Excluir Animal"); // RF003
                Console.WriteLine("4. Listar Plantel");
                CowView.WriteRedText("5. Registrar Produção de Leite");
                //Console.WriteLine("5. Registrar Produção de Leite"); // RF004
                CowView.WriteRedText("6. Visualizar Produção");
                //Console.WriteLine("6. Visualizar Produção"); // RF005
                //Console.WriteLine("7. Gerar Relatório"); // RF006
                CowView.WriteRedText("7. Gerar Relatório");
                // RF007 não implementado
                Console.WriteLine("0. Sair");

                Console.Write("\nEscolha uma opção: ");

                choice = Console.ReadLine()!;
                switch (choice)
                {
                    case "1": // Cadastro de Animal
                        RegisterAnimal();
                        break;
                    case "2": // Atualizar Animal
                        UpdateAnimal();
                        break;
                    case "3": // Excluir Animal
                        DeleteAnimal();
                        break;
                    case "4": // Listar Plantel
                        ListCowsRecords();
                        break;
                    case "5": // Registrar Produção de Leite
                        RegisterMilkProduction();
                        break;
                    case "6": // Visualizar Produção
                        ViewProduction();
                        break;
                    case "7": // Gerar Relatório
                        GenerateReport();
                        break;
                    case "0": // Sair do sistema
                        Console.WriteLine("Volte Sempre!!");
                        exit = true;
                        break;
                    default: // Opção inválida
                        Console.WriteLine("Opção inválida. Por favor, tente novamente.");
                        Console.ReadKey();
                        break;
                }
            } while (!exit);
        }

        // Valida e chama o Insert no Controller
        // 1. Cadastro
        void RegisterAnimal()
        {
            Console.Clear();
            Console.WriteLine("=== Cadastro de Animal ===");

            string name;
            DateTime birthDate;
            double weight;
            int earring;
            int frEarring;
            int momEarring;
            string breed;

            // Validação do Nome
            name = validator.ValidateName();

            // Validação da Data de Nascimento
            birthDate = validator.ValidateBirthDate();

            // Validação do Peso
            weight = validator.ValidateWeight();

            // Validação do Brinco
            earring = validator.ValidateEarring("Brinco");

            // Validação do Brinco do Pai
            frEarring = validator.ValidateFatherEarring();

            // Validação do Brinco da Mãe
            momEarring = validator.ValidateEarring("Brinco da Mãe");

            // Validação da Raça
            breed = validator.ValidateBreed();

            // Colocando em objeto e Inserindo
            Cow newCow = new Cow(name, birthDate, weight, earring, frEarring, momEarring, breed);
            controller.InsertAnimal(newCow);

            Console.WriteLine("Aperte qualquer tecla para continuar...");
            Console.ReadKey();
        }

        // 2. Listar Animais
        void UpdateAnimal()
        {
            Console.Clear();
            Console.WriteLine("=== Atualizar Animal ===");
            // Implementar
            CowView.WriteRedText("Em Desenvolvimento!");
            Console.ReadKey();
        }

        // 3 . Excluir Animais
        // Chama o DeleteAnimal no Controller
        void DeleteAnimal()
        {
            // Pega todas as vacas
            var animals = cowRepository.GetAll();

            Console.Clear();
            Console.WriteLine("=== Deletar Animais ===");
            if (animals.Count == 0){
                Console.WriteLine("Nenhum animal cadastrado.");
                Console.WriteLine("Pressione qualquer tecla para continuar...");
                Console.ReadKey();
            }else
            {
                 controller.ViewAnimals(true);
            }
        }

        // Chama o ViewAnimals no Controller
        // 4. Listar Animais
        private void ListCowsRecords()
        {
            // Pega todas as vacas
            var animals = cowRepository.GetAll();

            Console.Clear();
            Console.WriteLine("=== Listar Animais ===");
            if(animals.Count == 0)
            {
                Console.WriteLine("Pressione qualquer tecla para continuar...");
                Console.WriteLine("Nenhum animal cadastrado.");
                Console.ReadKey();
            }else
            {
                controller.ViewAnimals(false);
            }
        }

        // 5. Registrar Producao de Leite
        void RegisterMilkProduction()
        {
            Console.Clear();
            Console.WriteLine("=== Registrar Produção de Leite ===");
            // Implementar
            CowView.WriteRedText("Em Desenvolvimento!");
            Console.ReadKey();
        }

        // 6. Visualizar Produção
        void ViewProduction()
        {
            Console.Clear();
            Console.WriteLine("=== Visualizar Produção ===");
            // Implementar
            CowView.WriteRedText("Em Desenvolvimento!");
            Console.ReadKey();
        }

        // 7. Gerar Relatório
        void GenerateReport()
        {
            Console.Clear();
            Console.WriteLine("=== Gerar Relatório ===");
            // Implementar
            CowView.WriteRedText("Em Desenvolvimento!");
            Console.ReadKey();
        }

        // Outros métodos

        // Metodos para Pintar texto
        // Classes static pois ao intanciar o CowView o init, recria ao menu
        public static void WriteRedText(string message)
        {
            // Salvando cor original
            var originalColor = Console.ForegroundColor;
            Console.ForegroundColor = ConsoleColor.Red;

            Console.WriteLine(message);
            Console.ForegroundColor = originalColor;
        }

        public static void WriteGreenText(string message)
        {
            var originalColor = Console.ForegroundColor;
            Console.ForegroundColor = ConsoleColor.Green;

            Console.WriteLine(message);
            Console.ForegroundColor = originalColor;
        }

        // Método para exibir o número do brinco do pai ou indicar se foi inseminação artificial
        public static string DisplayFather(int frEarring)
        {
            if (frEarring == 0)
            {
                return "Inseminação Artificial";
            }
            return frEarring.ToString();
        }

        public static void DisplayCows(List<Cow> cows, int currentIndex)
        {
            var cow = cows[currentIndex];
            Console.Clear();

            Console.WriteLine("Animais cadastrados:");
            Console.WriteLine("=======================================");
            Console.WriteLine($"Nome: {cow.Name}");
            Console.WriteLine($"Brinco: {cow.Earring}");
            Console.WriteLine($"Peso: {cow.Weight} kg");
            Console.WriteLine($"Raça: {cow.Breed}");
            Console.WriteLine("---------------------------------------");
            Console.WriteLine($"Brinco do Pai: {DisplayFather(cow.FrEarring)}");
            Console.WriteLine($"Brinco da Mãe: {cow.MomEarring}");
            Console.WriteLine("=======================================");

            Console.WriteLine($"<< {currentIndex + 1} / {cows.Count} >>");
            Console.WriteLine("Pressione '<-' para voltar, '->' para avançar");
        }
    }
}