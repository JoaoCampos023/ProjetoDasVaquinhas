using GerenciamentoGado.Models;
using GerenciamentoGado.Repositories;
using GerenciamentoGado.Validators;
using System;

namespace GerenciamentoGado.Services
{
    public class AnimalService
    {
        private readonly IAnimalRepository _animalRepository;
        private readonly AnimalValidator _validator;

        public AnimalService(IAnimalRepository animalRepository, AnimalValidator validator)
        {
            _animalRepository = animalRepository;
            _validator = validator;
        }

        public void CadastrarAnimal(Animal animal)
        {
            if (!_validator.ValidarAnimal(animal))
                throw new ArgumentException("Dados do animal inválidos");

            if (_animalRepository.BrincoExiste(animal.Brinco))
                throw new ArgumentException("Brinco já cadastrado");

            _animalRepository.Adicionar(animal);
        }

        public void AtualizarAnimal(Animal animal)
        {
            if (!_validator.ValidarAnimal(animal))
                throw new ArgumentException("Dados do animal inválidos");

            var animalExistente = _animalRepository.ObterPorBrinco(animal.Brinco);
            if (animalExistente == null)
                throw new ArgumentException("Animal não encontrado");

            _animalRepository.Atualizar(animal);
        }

        public void RemoverAnimal(int brinco)
        {
            _animalRepository.Remover(brinco);
        }

        public Animal ObterAnimal(int brinco)
        {
            return _animalRepository.ObterPorBrinco(brinco);
        }

        public List<Animal> ListarAnimais()
        {
            return _animalRepository.ListarTodos();
        }
    }
}