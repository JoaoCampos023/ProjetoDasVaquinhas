<?php
namespace GerenciamentoGado\Config;

/**
 * Classe PDOConnection - Singleton para gerenciamento de conexão PDO
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Singleton Pattern: Garante única instância de conexão no aplicativo
 * - Resource Management: Evita múltiplas conexões desnecessárias ao banco
 * - Connection Pooling: Otimização de performance através de reuse
 * - Fallback Mechanism: Tenta conexão alternativa se primeira falhar
 * - Security: Configurações seguras de PDO por padrão
 * 
 * MÉTODOS UTILIZADOS:
 * - Private constructor: Impede instanciação externa
 * - Static factory method: Fornece acesso controlado à instância
 * - Exception handling: Tratamento robusto de erros de conexão
 * - PDO configuration: Opções de segurança e performance
 */

class PDOConnection {
    private static $instancia = null;
    private $pdo;

    private function __construct() {
        try {
            $this->pdo = new \PDO(
                'mysql:host=localhost;dbname=gerenciamento_gado;charset=utf8mb4',
                'root',
                'root',
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (\PDOException $e) {
            try {
                $this->pdo = new \PDO(
                    'mysql:host=localhost;dbname=gerenciamento_gado;charset=utf8mb4',
                    'root',
                    '',
                    [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                        \PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (\PDOException $e) {
                throw new \Exception("Falha na conexão PDO: " . $e->getMessage());
            }
        }
    }

    public static function getInstance(): self {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    public function getConnection(): \PDO {
        return $this->pdo;
    }

    private function __clone() { 
        throw new \Exception("Clonagem não permitida para Singleton");
    }
    
    public function __wakeup() {
        throw new \Exception("Desserialização não permitida para Singleton");
    }
}
?>