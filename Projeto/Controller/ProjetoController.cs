using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;
using Projeto.Models;
using Projeto.Repository;
using Projeto.View;

namespace Projeto.Controller
{
    public class ProjetoController
    {
        private IRepository<Vaca> cadastroRepository;
        private List<Vaca> vacas;

        public ProjetoController()
        {
            cadastroRepository = new CadastroRepository();
            vacas = new List<Vaca>();
        }

        public void InserirCadastro (string nome, DateTime dataNascimento, double peso, int brinco, int brincoPai, int brincoMae, string raca)
        {
            //Cadastro novoCadastro = new Cadastro(nome, peso, brinco,raca);
            //cadastroRepository.Adicionar(novoCadastro);
        }

        public void RemoverCadastro (int brinco)
        {
            cadastroRepository.Remover(brinco);
        }
    }
}