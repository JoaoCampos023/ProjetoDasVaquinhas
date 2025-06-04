using System.Collections.Generic;
using System.Linq;
using GerenciamentoGado.Models;

namespace GerenciamentoGado.Repositories
{
    public class AnimalRepository : IAnimalRepository
    {
        private readonly List<Animal> _animais = new List<Animal>();

        public void Adicionar(Animal animal)
        {
            _animais.Add(animal);
        }

        public void Atualizar(Animal animal)
        {
            var animalExistente = _animais.FirstOrDefault(a => a.Brinco == animal.Brinco);
            if (animalExistente != null)
            {
                animalExistente.Nome = animal.Nome;
                animalExistente.DataNascimento = animal.DataNascimento;
                animalExistente.Sexo = animal.Sexo;
                animalExistente.Raca = animal.Raca;
                animalExistente.BrincoMae = animal.BrincoMae;
                animalExistente.BrincoPai = animal.BrincoPai;
                animalExistente.Peso = animal.Peso;
            }
        }

        public void Remover(int brinco)
        {
            _animais.RemoveAll(a => a.Brinco == brinco);
        }

        public Animal ObterPorBrinco(int brinco)
        {
            return _animais.FirstOrDefault(a => a.Brinco == brinco);
        }

        public List<Animal> ListarTodos()
        {
            return _animais;
        }

        public bool BrincoExiste(int brinco)
        {
            return _animais.Any(a => a.Brinco == brinco);
        }
    }
}