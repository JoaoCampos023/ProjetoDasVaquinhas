using GerenciamentoGado.Repositories;
using GerenciamentoGado.Services;
using GerenciamentoGado.Validators;
using GerenciamentoGado.Views;

class Program
{
    static void Main()
    {
        // Configurar repositórios (em memória)
        var animalRepository = new AnimalRepository();
        var producaoRepository = new ProducaoLeiteRepository();
        var validator = new AnimalValidator(animalRepository);

        // Configurar serviços
        var animalService = new AnimalService(animalRepository, validator);
        var producaoService = new ProducaoLeiteService(producaoRepository, animalRepository);

        // Iniciar menu principal
        var menu = new MenuPrincipal(animalService, producaoService);
        menu.ExibirMenu();
    }
}