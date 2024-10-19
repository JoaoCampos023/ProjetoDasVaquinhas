using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;

namespace Projeto.Models
{
    public class Cadastro
    {
        public List<Cadastro> Cadastros { get; private set; }
        public List<int> Quantidades { get; private set; }
        public Customer Customer { get; private set; }

        public Cadastro (Cadastro cadastro)
        {
            Cadastros = new List<Cadastro>();
            Quantidades = new List<int>();
        }

        public void AdicionarCadastro (Cadastro cadastro, int quantidade)
        {
            Cadastros.Add(cadastro);
            Quantidades.Add(quantidade);
        }
    }
}