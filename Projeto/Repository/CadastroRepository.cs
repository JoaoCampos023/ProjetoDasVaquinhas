using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;
using Projeto.Models;

namespace Projeto.Repository
{
    public class CadastroRepository : IRepository<Vaca>
    {
        private List<Vaca> cadastros;

        public CadastroRepository()
        {
            cadastros = new List<Vaca>();
        }

        public void Adicionar(Vaca vaca)
        {
            cadastros.Add(vaca);
        }

        public void Remover (string nome)
        {
            Vaca vacaARemover = cadastros.FirstOrDefault(c => c.Nome == nome);
            if (vacaARemover != null)
            {
                cadastros.Remove(vacaARemover);
                Console.WriteLine($"Cadastro {nome} removido com sucesso.");
            }
            else
            {
                Console.WriteLine($"Cadastro {nome} nao encontrado.");
            }
        }

        public List<Vaca> Listar()
        {
            return new List<Vaca>(cadastros);
        }
    }
}