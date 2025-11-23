<?php
namespace GerenciamentoGado\Config;

class Database {
    private static $connection = null;
    
    private $host;
    private $username;
    private $password;
    private $database;
    private $port;

    public function __construct() {
        $this->host = "localhost";
        $this->username = "root"; 
        $this->password = "root";
        $this->database = "gerenciamento_gado";
        $this->port = 3306;
    }

    public function getConnection() {
        if (self::$connection === null) {
            try {
                self::$connection = new \mysqli($this->host, $this->username, $this->password, '', $this->port);
                
                if (self::$connection->connect_error) {
                    $this->password = "";
                    self::$connection = new \mysqli($this->host, $this->username, $this->password, '', $this->port);
                    
                    if (self::$connection->connect_error) {
                        throw new \Exception("Falha na conexão com MySQL: " . self::$connection->connect_error);
                    }
                }

                $this->createDatabase();
                self::$connection->select_db($this->database);
                $this->createTables();

            } catch (\Exception $e) {
                throw new \Exception("Erro de conexão: " . $e->getMessage());
            }
        }

        return self::$connection;
    }

    private function createDatabase() {
        $sql = "CREATE DATABASE IF NOT EXISTS `{$this->database}` 
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        
        if (!self::$connection->query($sql)) {
            throw new \Exception("Erro ao criar banco de dados: " . self::$connection->error);
        }
    }

    private function createTables() {
        $sqlAnimais = "
        CREATE TABLE IF NOT EXISTS `animais` (
            `brinco` INT PRIMARY KEY,
            `nome` VARCHAR(100) NOT NULL,
            `data_nascimento` DATE NOT NULL,
            `sexo` ENUM('M', 'F') NOT NULL,
            `raca` VARCHAR(50) NOT NULL,
            `brinco_mae` INT DEFAULT 0,
            `brinco_pai` INT DEFAULT 0,
            `peso` DECIMAL(10,2) NOT NULL,
            `data_cadastro` DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_sexo` (`sexo`),
            INDEX `idx_brinco_mae` (`brinco_mae`),
            INDEX `idx_brinco_pai` (`brinco_pai`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";

        $sqlProducao = "
        CREATE TABLE IF NOT EXISTS `producao_leite` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `brinco_animal` INT NOT NULL,
            `data_producao` DATE NOT NULL,
            `quantidade_manha` DECIMAL(10,2) NOT NULL,
            `quantidade_tarde` DECIMAL(10,2) NOT NULL,
            `observacoes` TEXT,
            `data_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`brinco_animal`) REFERENCES `animais`(`brinco`) ON DELETE CASCADE,
            INDEX `idx_brinco_animal` (`brinco_animal`),
            INDEX `idx_data_producao` (`data_producao`),
            INDEX `idx_animal_data` (`brinco_animal`, `data_producao`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";

        $queries = [$sqlAnimais, $sqlProducao];

        foreach ($queries as $sql) {
            if (!self::$connection->query($sql)) {
                if (strpos(self::$connection->error, 'foreign key constraint') !== false) {
                    $sqlProducaoSemFK = "
                    CREATE TABLE IF NOT EXISTS `producao_leite` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `brinco_animal` INT NOT NULL,
                        `data_producao` DATE NOT NULL,
                        `quantidade_manha` DECIMAL(10,2) NOT NULL,
                        `quantidade_tarde` DECIMAL(10,2) NOT NULL,
                        `observacoes` TEXT,
                        `data_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
                        INDEX `idx_brinco_animal` (`brinco_animal`),
                        INDEX `idx_data_producao` (`data_producao`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                    ";
                    
                    if (!self::$connection->query($sqlProducaoSemFK)) {
                        throw new \Exception("Erro ao criar tabela producao_leite: " . self::$connection->error);
                    }
                } else {
                    throw new \Exception("Erro ao criar tabela: " . self::$connection->error);
                }
            }
        }
    }

    public function closeConnection() {
        if (self::$connection !== null) {
            self::$connection->close();
            self::$connection = null;
        }
    }

    public function __destruct() {
        $this->closeConnection();
    }
}
?>