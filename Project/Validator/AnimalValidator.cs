using GerenciamentoGado.Models;
using System;

namespace GerenciamentoGado.Validators
{
    public class AnimalValidator
    {
        public bool ValidarAnimal(Animal animal)
        {
            if (animal == null)
                return false;

            if (string.IsNullOrWhiteSpace(animal.Nome))
                return false;

            if (animal.Brinco <= 0)
                return false;

            if (animal.DataNascimento > DateTime.Now)
                return false;

            if (string.IsNullOrWhiteSpace(animal.Sexo) || 
                (animal.Sexo != "M" && animal.Sexo != "F"))
                return false;

            if (string.IsNullOrWhiteSpace(animal.Raca))
                return false;

            return true;
        }

        public bool ValidarBrincoMae(int brincoMae, string sexo)
        {
            if (sexo == "M") // Machos não podem ter brinco da mãe
                return brincoMae == 0;
            
            return true;
        }
    }
}