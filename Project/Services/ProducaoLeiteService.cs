using GerenciamentoGado.Models;
using GerenciamentoGado.Repositories;
using System;
using System.Collections.Generic;

namespace GerenciamentoGado.Services
{
    public class ProducaoLeiteService
    {
        private readonly IProducaoLeiteRepository _producaoRepository;
        private readonly IAnimalRepository _animalRepository;

        public ProducaoLeiteService(
            IProducaoLeiteRepository producaoRepository, 
            IAnimalRepository animalRepository)
        {
            _producaoRepository = producaoRepository;
            _animalRepository = animalRepository;
        }

        public void RegistrarProducao(ProducaoLeite producao)
        {
            if (producao.QuantidadeManha < 0 || producao.QuantidadeTarde < 0)
            throw new ArgumentException("Quantidades não podem ser negativas");

            var animal = _animalRepository.ObterPorBrinco(producao.BrincoAnimal);
    
            if (animal == null)
            throw new ArgumentException("Animal não encontrado");

            // Valida se o animal é uma vaca (sexo "F")
            if (animal.Sexo != "F")
            throw new ArgumentException("Produção de leite permitida apenas para fêmeas (vacas)");

        _producaoRepository.Adicionar(producao);
        }

        public List<ProducaoLeite> ObterProducoesPorAnimal(int brincoAnimal)
        {
            return _producaoRepository.ObterPorAnimal(brincoAnimal);
        }

        public List<ProducaoLeite> ObterTodasProducoes()
        {
            return _producaoRepository.ObterTodos();
        }

        public List<ProducaoLeite> ObterProducoesPorPeriodo(DateTime inicio, DateTime fim)
        {
            if (inicio > fim)
                throw new ArgumentException("Data inicial não pode ser maior que data final");

            return _producaoRepository.ObterPorPeriodo(inicio, fim);
        }

        public Dictionary<int, double> CalcularTotalProducaoPorAnimal()
        {
            var producoes = _producaoRepository.ObterTodos();
            return producoes
                .GroupBy(p => p.BrincoAnimal)
                .ToDictionary(g => g.Key, g => g.Sum(p => p.TotalDia));
        }
    }
}