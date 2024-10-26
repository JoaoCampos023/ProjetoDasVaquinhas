using System.IO;
using System.Text.Json;
using System.Collections.Generic;

public class JsonFileHandler<T>
{
    private readonly string filePath;

    public JsonFileHandler()
    {
        // Define o caminho da pasta 'Repository' a partir do diretório do projeto
        string projectDirectory = Path.GetFullPath(Path.Combine(AppDomain.CurrentDomain.BaseDirectory, @"..\..\..\.."));
        string repositoryPath = Path.Combine(projectDirectory, "Project", "Repository");

        // Cria a pasta 'Repository' se não existir
        if (!Directory.Exists(repositoryPath))
        {
            Directory.CreateDirectory(repositoryPath);
        }

        // Cria o caminho do arquivo JSON na pasta 'Repository'
        filePath = Path.Combine(repositoryPath, "register.json");
    }

    // Método para salvar a lista em um arquivo JSON
    public void SaveToFile(List<T> items)
    {
        var json = JsonSerializer.Serialize(items, new JsonSerializerOptions { WriteIndented = true });
        File.WriteAllText(filePath, json);
        // Imprime o caminho do JSON para depuração
        //Console.WriteLine($"Dados salvos em: {filePath}"); 
    }

    // Método para carregar a lista de um arquivo JSON
    public List<T> LoadFromFile()
    {
        // Mostra o caminho do arquivo
        Console.WriteLine($"Tentando ler o arquivo JSON em: {filePath}");
        if (File.Exists(filePath))
        {
            var json = File.ReadAllText(filePath);
            // Imprime o conteúdo do JSON para depuração
            /*
            Console.WriteLine("Conteúdo do JSON lido:");
            Console.WriteLine(json); */

            var items = JsonSerializer.Deserialize<List<T>>(json);
            if (items != null)
            {
                return items;
            }
            else
            {
                Console.WriteLine("A desserialização retornou uma lista nula.");
            }
        }
        else
        {
            Console.WriteLine("O arquivo não existe.");
        }

        // Retorna uma lista vazia se houver algum erro ou se o arquivo não existir
        return new List<T>(); 
    }
}
