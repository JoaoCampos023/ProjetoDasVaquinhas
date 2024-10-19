using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;

namespace Projeto.Repository
{
    public interface IRepository<T>
    {
        void Adicionar(T item);
        void Remover(string nome);
        //T Buscar(string termo);
        List<T> Listar();        
    }
}