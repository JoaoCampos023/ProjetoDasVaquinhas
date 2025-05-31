using System.Collections.Generic;
using GerenciamentoGado.Models;

namespace GerenciamentoGado.Repositories
{
    public interface IProducaoLeiteRepository
    {
        void Adicionar(ProducaoLeite producao);
        List<ProducaoLeite> ObterPorAnimal(int brincoAnimal);
        List<ProducaoLeite> ObterTodos();
        List<ProducaoLeite> ObterPorPeriodo(DateTime inicio, DateTime fim);
    }
}