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

        public void Remover (int brinco)
        {
            Vaca ?vacaARemover = cadastros.FirstOrDefault(c => c.Brinco == brinco);
            if (vacaARemover != null)
            {
                cadastros.Remove(vacaARemover);
                Console.WriteLine($"Cadastro {brinco} removido com sucesso.");
            }
            else
            {
                Console.WriteLine($"Cadastro {brinco} nao encontrado.");
            }
        }

        public List<Vaca> Listar()
        {
            return new List<Vaca>(cadastros);
        }
    }
}