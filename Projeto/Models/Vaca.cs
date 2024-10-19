using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;

namespace Projeto.Models
{
    public class Vaca
    {
        public string Nome { get; set; }
        public DateTime DataNascimento { get; set; }
        public double Peso { get; set; }
        public int Brinco { get; set; }
        public int BrincoPai { get; set; }
        public int BrincoMae { get; set; }
        public string Raca { get; set; }

        public Vaca (string nome, DateTime dataNascimento, double peso, int brinco, int brincoPai, int brincoMae, string raca)
        {
            Nome = nome;
            DataNascimento = dataNascimento;
            Peso = peso;
            Brinco = brinco;
            BrincoPai = brincoPai;
            BrincoMae = brincoMae;
            Raca = raca;
        }

        public override string ToString()
        {
            return $"Nome: {Nome},\n Peso: {Peso},\n Brinco: {Brinco},\n Raça: {Raca}";
        }       
    }
}