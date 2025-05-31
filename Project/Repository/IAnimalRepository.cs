using System.Collections.Generic;
using GerenciamentoGado.Models;

namespace GerenciamentoGado.Repositories
{
    public interface IAnimalRepository
    {
        void Adicionar(Animal animal);
        void Atualizar(Animal animal);
        void Remover(int brinco);
        Animal ObterPorBrinco(int brinco);
        List<Animal> ListarTodos();
        bool BrincoExiste(int brinco);
    }
}