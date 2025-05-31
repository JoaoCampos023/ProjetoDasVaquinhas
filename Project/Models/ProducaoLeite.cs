using System;

namespace GerenciamentoGado.Models
{
    public class ProducaoLeite
    {
        public int Id { get; set; }
        public int BrincoAnimal { get; set; }
        public DateTime DataProducao { get; set; }
        public double QuantidadeManha { get; set; }
        public double QuantidadeTarde { get; set; }
        public double TotalDia => QuantidadeManha + QuantidadeTarde;
        public string Observacoes { get; set; }

        public ProducaoLeite(int brincoAnimal, DateTime dataProducao, 
                            double quantidadeManha, double quantidadeTarde, 
                            string observacoes)
        {
            BrincoAnimal = brincoAnimal;
            DataProducao = dataProducao;
            QuantidadeManha = quantidadeManha;
            QuantidadeTarde = quantidadeTarde;
            Observacoes = observacoes;
        }
    }
}