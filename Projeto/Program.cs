using Projeto.Controller;
using Projeto.Models;
using Projeto.View;

bool aux = true;

do
{
    Console.WriteLine("**************");
    Console.WriteLine("Meu Programa");
    Console.WriteLine("**************");
    Console.WriteLine();

    Console.WriteLine("1 - Vaquinhas");
    Console.WriteLine("0 - Sair");

    int menu = 0;

    try
    {
        menu = Convert.ToInt32(Console.ReadLine());
        switch(menu)
        {
            case 1:
                ProjetoView projetoView = new ProjetoView();
            break;
            case 0:
                aux = false;
                Console.WriteLine("OBRIGADO E VOLTE SEMPRE");
            break;
            default:
                Console.WriteLine("Opção Invalida.");
            break;
        }
    }
    catch
    {
        Console.WriteLine("Opção Invalida");
        aux = true;
        menu = -1;        
    }
}while(aux);