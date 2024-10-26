using System.Collections.Generic;

namespace Project
{
    public class Cow
    {
        public string Name { get; set; }
        public DateTime BirthDate { get; set; }
        public double Weight { get; set; }
        public int Earring { get; set; }
        // Fr = father
        public string FrEarring { get; set; }
        // Mom = mãe
        public int MomEarring { get; set; }
        // Breed = raça
        public string Breed { get; set; }

        // Futuramente implementar um objeto para registro de leite
        // E fazer uma lista deste objeto aqui

        public Cow(string name, DateTime birthDate, double weight, int earring, string frEarring, int momEarring, string breed)
        {
            Name = name;
            BirthDate = birthDate;
            Weight = weight;
            Earring = earring;
            FrEarring = frEarring;
            MomEarring = momEarring;
            Breed = breed;
        }
    }
}