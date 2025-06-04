using System;

namespace GerenciamentoGado.Models
{
    public class Animal
    {
        public int Brinco { get; set; }
        public string Nome { get; set; }
        public DateTime DataNascimento { get; set; }
        public string Sexo { get; set; } // "M" ou "F"
        public string Raca { get; set; }
        public int BrincoMae { get; set; }
        public int BrincoPai { get; set; }
        public double Peso { get; set; }
        public DateTime DataCadastro { get; set; } = DateTime.Now;

        public Animal(int brinco, string nome, DateTime dataNascimento, string sexo, string raca, int brincoMae, int brincoPai, double peso)
        {
            Brinco = brinco;
            Nome = nome;
            DataNascimento = dataNascimento;
            Sexo = sexo;
            Raca = raca;
            BrincoMae = brincoMae;
            BrincoPai = brincoPai;
            Peso = peso;
        }
    }
}