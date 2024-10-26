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
                Console.WriteLine("4. Listar Registro de Vacas");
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
                    case "4": // Listar Registro de Vacas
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
            string frEarring;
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
            Console.Clear();
            while (true)
            {
                Console.Clear();
                controller.ViewAnimals();
                Console.WriteLine();
                Console.Write("Digite o número do brinco a ser excluído: ");
                string input = Console.ReadLine()!;

                // Tenta converter a entrada em um inteiro
                if (int.TryParse(input, out int earring))
                {
                    // Chama o método DeleteAnimal no Controller
                    Cow deletedCow = controller.DeleteAnimal(earring);

                    // Verifica se uma vaca foi excluída
                    if (deletedCow != null)
                    {
                        // Sai do loop se a exclusão for bem-sucedida
                        CowView.WriteGreenText($"'{deletedCow.Name}' foi excluída com sucesso.");
                        //Console.WriteLine("Aperte qualquer tecla para continuar...");
                        //Console.ReadKey();
                        break; 
                    }
                    else
                    {
                        Console.WriteLine($"Vaca com brinco {earring} não encontrada.");
                        Console.WriteLine("Aperte qualquer tecla para continuar...");
                        Console.ReadKey();
                    }
                }
                else
                {
                    Console.WriteLine("Entrada inválida. Por favor, digite um número de brinco válido.");
                    Console.ReadKey();
                }
            }
            Console.WriteLine("Aperte qualquer tecla para continuar...");
            Console.ReadKey();
        }

        // Chama o ViewAnimals no Controller
        // 4. Listar Animais
        private void ListCowsRecords()
        {
            Console.Clear();
            Console.WriteLine("=== Listar Animais ===");
            controller.ViewAnimals();
            Console.WriteLine("Aperte qualquer tecla para continuar...");
            Console.ReadKey();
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
    }
}