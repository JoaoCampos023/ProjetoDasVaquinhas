using System.Collections.Generic;
using System.IO; // Necessário para usar Path
using System;

namespace Project.Repository
{
    public class CowRepository
    {
        private List<Cow> cows = new List<Cow>();
        private JsonFileHandler<Cow> jsonFileHandler;

        public CowRepository()
        {
            jsonFileHandler = new JsonFileHandler<Cow>();
            // Carrega os dados do arquivo ao iniciar
            cows = jsonFileHandler.LoadFromFile();
        }

        // Método para inserir um novo animal
        public void Add(Cow cow)
        {
            cows.Add(cow);
            jsonFileHandler.SaveToFile(cows);
        }

        // Método para obter todos os animais
        public List<Cow> GetAll()
        {
            return cows;
        }

        // Método para remover animais
        public void Remove(Cow cow)
        {
            cows.Remove(cow);
            // Salva as mudanças após remover
            jsonFileHandler.SaveToFile(cows);
        }
    }
}
