using System;
using System.Collections.Generic;
using System.Linq;
using GerenciamentoGado.Models;

namespace GerenciamentoGado.Repositories
{
    public class ProducaoLeiteRepository : IProducaoLeiteRepository
    {
        private readonly List<ProducaoLeite> _producoes = new List<ProducaoLeite>();
        private int _nextId = 1;

        public void Adicionar(ProducaoLeite producao)
        {
            producao.Id = _nextId++;
            _producoes.Add(producao);
        }

        public List<ProducaoLeite> ObterPorAnimal(int brincoAnimal)
        {
            return _producoes
                .Where(p => p.BrincoAnimal == brincoAnimal)
                .OrderByDescending(p => p.DataProducao)
                .ToList();
        }

        public List<ProducaoLeite> ObterTodos()
        {
            return _producoes
                .OrderByDescending(p => p.DataProducao)
                .ToList();
        }

        public List<ProducaoLeite> ObterPorPeriodo(DateTime inicio, DateTime fim)
        {
            return _producoes
                .Where(p => p.DataProducao >= inicio && p.DataProducao <= fim)
                .OrderBy(p => p.DataProducao)
                .ToList();
        }
    }
}