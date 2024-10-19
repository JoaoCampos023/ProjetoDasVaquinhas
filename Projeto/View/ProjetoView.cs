using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;
using Projeto.Controller;

namespace Projeto.View
{
    public class ProjetoView
    {
        private ProjetoController projetoController;

        public ProjetoView()
        {
            projetoController = new ProjetoController();
            this.Init();
        }

        public void Init()
        {
            Console.WriteLine("*********************");
            Console.WriteLine("PROJETO DAS VAQUINHAS");
            Console.WriteLine("*********************");
            Console.WriteLine();

            bool aux = true;
            do
            {
                Console.WriteLine("\nSistema de Gerenciamento");
                Console.WriteLine("1 - Inserir Cadastro");
                Console.WriteLine("2 - Remover Cadastro");
                Console.WriteLine("3 - Buscar Cadastro");
                Console.WriteLine("4 - Listar Cadastros");
                Console.WriteLine("0 - Sair");
                Console.WriteLine("Escolha uma opção:");

                int menu = 0;

                try
                {
                    menu = Convert.ToInt32(Console.ReadLine());
                    switch(menu)
                    {
                        case 1:
                            InserirCadastro();
                        break;
                        case 2:
                            RemoverCadastro();
                        break;
                        case 3:
                            
                        break;
                        case 4:
                            
                        break;
                        case 0:
                            return;
                        default:
                            Console.WriteLine("Opção Invalida.");
                        break;
                    }
                }
                catch
                {
                    Console.WriteLine("Opção Invalida.");
                    menu = -1;
                }               
            }while(aux);
        }

        public void InserirCadastro()
{
            Console.WriteLine("Nome da Vaca: ");
            string? nome = Console.ReadLine();

            Console.WriteLine();
            Console.WriteLine("Brinco: ");
            int brinco;
            //Tenta converter uma string para int, se for falso retorna mensagem de erro
            if (int.TryParse(Console.ReadLine(), out brinco) == false)
            {
                Console.WriteLine("Entrada inválida, por favor insira um número.");
            }

            Console.WriteLine();
            Console.WriteLine("Peso: ");
            double peso;
            if (double.TryParse(Console.ReadLine(), out peso) == false)
            {
                Console.WriteLine("Entrada inválida, por favor insira um número.");
            }
            
            Console.WriteLine();
            Console.WriteLine("Brinco do Pai: ");
            int brincoPai;
            if (int.TryParse(Console.ReadLine(), out brincoPai) == false)
            {
                Console.WriteLine("Entrada inválida, por favor insira um número.");
            }


            Console.WriteLine();
            Console.WriteLine("Brinco da Mae: ");
            int brincoMae;
            if (int.TryParse(Console.ReadLine(), out brincoMae) == false)
            {
                Console.WriteLine("Entrada inválida, por favor insira um número.");
            }

            Console.WriteLine();
            Console.WriteLine("Raça: ");
            string? raca = Console.ReadLine();
            Console.WriteLine();
        }

        public void RemoverCadastro()
        {
            //Console.WriteLine("Numero do Brinco a remover: ");
            //projetoController.RemoverCadastro(vacaARemover!);
            //Console.WriteLine();
        }
    }
}