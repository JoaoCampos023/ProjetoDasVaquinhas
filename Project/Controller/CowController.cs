using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;
using Project.View;
using Project.Repository;

namespace Project.Controller
{
    public class CowController
    {
        private CowRepository cowRepository = new();
        private CowValidator cowValidator;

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
        public void ViewAnimals()
        {
            var cows = cowRepository.GetAll();
            if (cows.Count == 0)
            {
                Console.WriteLine("Nenhum animal cadastrado.");
                return;
            }

            Console.WriteLine("Animais cadastrados:");
            Console.WriteLine("=======================================");
            foreach (var cow in cows)
            {
                Console.WriteLine($"Nome: {cow.Name} ");
                Console.WriteLine($"Brinco: {cow.Earring}");
                Console.WriteLine($"Peso: {cow.Weight} kg");
                Console.WriteLine($"Raça: {cow.Breed}"); 
                Console.WriteLine("---------------------------------------");
                Console.WriteLine($"Brinco do Pai: {cow.FrEarring}");
                Console.WriteLine($"Brinco da Mãe: {cow.MomEarring}");
                Console.WriteLine("=======================================");
            }
            
        }

        public Cow DeleteAnimal(int earring)
        {
            // Busca o animal correspondente na lista através do repositório
            Cow animalToDelete = cowRepository.GetAll().FirstOrDefault(cow => cow.Earring == earring)!;

            if (animalToDelete != null)
            {
                // Remove o animal da lista no repositório
                cowRepository.Remove(animalToDelete); 
                // Retorna a vaca que foi excluída
                return animalToDelete; 
            }
            return null!; 
        }
    }
}