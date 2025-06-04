using GerenciamentoGado.Models;
using System;
using GerenciamentoGado.Repositories;

namespace GerenciamentoGado.Validators
{
    public class AnimalValidator
    {
        private readonly IAnimalRepository _animalRepository;

        public AnimalValidator(IAnimalRepository animalRepository)
        {
            _animalRepository = animalRepository;
        }

        public bool ValidarAnimal(Animal animal)
        {
            if (animal == null)
            {
                Console.WriteLine("Animal é nulo!"); // Debug (opcional)
                return false;
            }

            if (string.IsNullOrWhiteSpace(animal.Nome))
                throw new ArgumentException("Nome do animal é obrigatório.");

            if (animal.Brinco <= 0)
                throw new ArgumentException("Brinco deve ser maior que zero.");

            if (animal.DataNascimento > DateTime.Now)
                throw new ArgumentException("Data de nascimento não pode ser no futuro.");

            if (string.IsNullOrWhiteSpace(animal.Sexo) || (animal.Sexo != "M" && animal.Sexo != "F"))
                throw new ArgumentException("Sexo deve ser 'M' (Macho) ou 'F' (Fêmea).");

            if (string.IsNullOrWhiteSpace(animal.Raca))
                throw new ArgumentException("Raça é obrigatória.");

            if (animal.Peso <= 0)
                throw new ArgumentException("Peso deve ser maior que zero.");

            // Validações de brincos dos pais
            if (animal.BrincoMae < 0 || animal.BrincoPai < 0)
                throw new ArgumentException("Brincos dos pais não podem ser negativos.");

            if (animal.Brinco == animal.BrincoMae || animal.Brinco == animal.BrincoPai)
                throw new ArgumentException("Animal não pode ter o mesmo brinco que seus pais.");

            if (animal.BrincoMae > 0 && animal.BrincoPai > 0 && animal.BrincoMae == animal.BrincoPai)
                throw new ArgumentException("Mãe e pai não podem ter o mesmo brinco.");

            return true;
        }
    }
}