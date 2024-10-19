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

        public void InserirCadastro (string nome, double peso, int brinco,string raca)
        {
            //Vaca novaVaca = new Vaca (nome, peso, brinco, raca);
            //cadastroRepository.Adicionar(novaVaca);
        }

        public void RemoverCadastro (string nome)
        {
            cadastroRepository.Remover(nome);
        }

        public List<Vaca> ListarCadastros()
        {
            return cadastroRepository.Listar();
        }

        public Cadastro RegistrarCadastro (Vaca vaca)
        {
            Cadastro cadastro = new Cadastro(vaca);
            cadastro.Add(vaca);
            return cadastro;
        }
    }
}