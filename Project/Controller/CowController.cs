using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;
using Project.View;
using System.Runtime;
using Project.Repository;

namespace Project.Controller
{
    public class CowController
    {
        private CowRepository cowRepository = new();
        private CowValidator cowValidator;
        public bool AllowDelete { get; set; } // Atributo para controlar a exclusão

        public CowController()
        {
            // Inicializa o CowValidator com a lista de vacas já registradas
            var registeredCows = cowRepository.GetAll();
            cowValidator = new CowValidator(registeredCows);
        }

        // Método para inserir um novo animal
        public void InsertAnimal(Cow cow)
        {
            if (cowValidator.ValidateCow(cow))
            {
                cowRepository.Add(cow);
                CowView.WriteGreenText($"{cow.Name} cadastrada com sucesso!");
            }
            else
            {
                CowView.WriteRedText($"Falha ao cadastrar {cow.Name}: Erros de validação.");
            }
        }

        // Método para visualizar todos os animais
        public void ViewAnimals(bool allowDelete)
        {
            // Pegando a lista de vacas
            var cows = cowRepository.GetAll();
            int currentIndex = 0;

            while (true)
            {
                Console.Clear();
                // Exibe os dados dos animais
                CowView.DisplayCows(cows, currentIndex); 

                // Linha para ajudar no debug
                //Console.WriteLine($"Allow delete: {allowDelete}");
                Console.WriteLine("Pressione 'Enter' para voltar ao menu.");
                if (allowDelete)
                {
                    Console.WriteLine("Aperte 'Delete' para excluir o animal atual.");
                }
                
                var key = Console.ReadKey(true).Key;
                // Seta esquerda para Voltar
                if (key == ConsoleKey.LeftArrow) 
                {
                    if (currentIndex > 0)
                        currentIndex--;
                }
                // Seta direita para Voltar
                else if (key == ConsoleKey.RightArrow) 
                {
                    if (currentIndex < cows.Count - 1)
                        currentIndex++;
                }
                // Enter para Voltar ao menu
                else if (key == ConsoleKey.Enter)
                {
                    break;
                }
                // Apertar Delete para Excluir
                else if (allowDelete && key == ConsoleKey.Delete) 
                {
                    // Obtém o brinco do animal atualmente selecionado
                    int earring = cows[currentIndex].Earring;

                    // Exclui o animal
                    DeleteAnimal(earring); 

                    break;
                }
            }
        }


        // Supondo que o método DeleteAnimal seja algo assim
        public void DeleteAnimal(int earring) // Retorna um Cow ou null
        {
            Cow? animalToDelete = cowRepository.GetAll().FirstOrDefault(cow => cow.Earring == earring);
            if (animalToDelete != null)
            {
                cowRepository.Remove(animalToDelete);
                CowView.WriteGreenText($"Nome: {animalToDelete.Name}\nBrinco: {animalToDelete.Earring} \nExcluída com sucesso.");
                Console.WriteLine("Pressione qualquer tecla para continuar...");
                Console.ReadKey();
            }
            CowView.WriteRedText("Animal não encontrado!");
        }

    }
}
