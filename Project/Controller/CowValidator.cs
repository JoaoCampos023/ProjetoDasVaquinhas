using System;
using System.Collections.Generic;
using System.Globalization;

namespace Project
{
    public class CowValidator
    {
        // Lista de vacas registradas
        private readonly List<Cow> registeredCows;
        private List<string> earringList = new List<string>();


        public CowValidator(List<Cow> cows)
        {
            // Inicializa a lista com as vacas registradas
            registeredCows = cows;
        }

        // Método para validar o nome
        public string ValidateName()
        {
            while (true)
            {
                Console.Write("Nome: ");
                string name = Console.ReadLine()!;
                if (!string.IsNullOrWhiteSpace(name))
                {
                    // Formata a string para começar com letra maiúscula
                    return char.ToUpper(name[0]) + name.Substring(1).ToLower();
                }

                Console.WriteLine("Nome não pode ser vazio. Tente novamente.");
            }
        }

        // Método para validar a data de nascimento
        public DateTime ValidateBirthDate()
        {
            while (true)
            {
                Console.Write("Data de Nascimento (dd/MM/yyyy): ");
                string input = Console.ReadLine()!;

                if (DateTime.TryParseExact(input, "dd/MM/yyyy",
                    CultureInfo.InvariantCulture,
                    DateTimeStyles.None, out DateTime birthDate))
                {
                    // Verifica se a data de nascimento é maior que a data atual
                    if (birthDate > DateTime.Now)
                    {
                        Console.WriteLine("A data de nascimento não pode ser maior que a data atual. Tente novamente.");
                        continue;
                    }
                    return birthDate;
                }

                Console.WriteLine("Data inválida. Tente novamente.");
            }
        }

        // Método para validar o peso
        public double ValidateWeight()
        {
            while (true)
            {
                Console.Write("Peso (kg): ");
                if (double.TryParse(Console.ReadLine(), out double weight) && weight > 0)
                    return weight;

                Console.WriteLine("Peso deve ser um número positivo. Tente novamente.");
            }
        }

        // Método genérico para validar o número do brinco
        public int ValidateEarring(string earringType)
        {
            while (true)
            {
                Console.Write($"{earringType}: ");
                if (int.TryParse(Console.ReadLine(), out int earring) && earring > 0)
                {
                    // Verifica se o brinco já está cadastrado
                    if (IsEarringRegistered(earring))
                    {
                        Console.WriteLine($"{earringType} já está cadastrado. Tente novamente.");
                        continue;
                    }
                    // Adiciona o brinco à lista
                    earringList.Add(earring.ToString());
                    return earring;
                }

                Console.WriteLine($"{earringType} deve ser um número positivo. Tente novamente.");
            }
        }

        // Método para validar o número do brinco do pai
        public string ValidateFatherEarring()
        {
            while (true)
            {
                Console.Write("Brinco do Pai (0 para Inseminação Artificial): ");
                string input = Console.ReadLine()!;

                if (string.IsNullOrWhiteSpace(input))
                {
                    Console.WriteLine("Entrada não pode ser vazia. Tente novamente.");
                    continue;
                }

                if (input == "0")
                {
                    earringList.Add("Inseminação Artificial");
                    return "Inseminação Artificial";
                }

                if (int.TryParse(input, out int fatherEarring) && fatherEarring > 0)
                {
                    // Verifica se o brinco do pai já está cadastrado
                    if (IsEarringRegistered(fatherEarring))
                    {
                        Console.WriteLine("Brinco do Pai já está cadastrado. Tente novamente.");
                        continue;
                    }
                    // Adiciona o brinco à lista
                    earringList.Add(fatherEarring.ToString());
                    return fatherEarring.ToString();
                }

                Console.WriteLine("Entrada inválida. Tente novamente.");
            }
        }

        // Método para validar a raça
        public string ValidateBreed()
        {
            while (true)
            {
                Console.Write("Raça: ");
                string breed = Console.ReadLine()!;
                if (!string.IsNullOrWhiteSpace(breed))
                {
                    // Formata a string para começar com letra maiúscula
                    return char.ToUpper(breed[0]) + breed.Substring(1).ToLower();
                }

                Console.WriteLine("Raça não pode ser vazia. Tente novamente.");
            }
        }

        // Método para verificar se o brinco está cadastrado
        private bool IsEarringRegistered(int earring)
        {
            // Verifica se o earring está cadastrado como brinco ou brinco da mãe
            bool isEarringRegistered = registeredCows.Exists(cow => cow.Earring == earring);
            bool isMomEarringRegistered = registeredCows.Exists(cow => cow.MomEarring == earring);
            bool isFatherEarringRegistered = registeredCows.Exists(cow => int.TryParse(cow.FrEarring, out int fatherEarring) && fatherEarring == earring);
            bool isInList = earringList.Contains(earring.ToString());

            // Retorna verdadeiro se qualquer uma das condições for atendida
            return isEarringRegistered || isMomEarringRegistered || isFatherEarringRegistered || isInList;
        }

        // Valida para poder excluir
        public bool ValidateCow(Cow cow)
        {
            if (IsEarringRegistered(cow.Earring))
            {
                Console.WriteLine("Brinco já está cadastrado.");
                return false;
            }

            return true;
        }
    }
}