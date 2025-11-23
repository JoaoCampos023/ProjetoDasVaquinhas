<?php
namespace GerenciamentoGado\Traits;

/**
 * TRAIT PATTERN: Logger - Funcionalidade transversal de logging
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - CROSS-CUTTING CONCERN: Logging é necessidade que atravessa múltiplas camadas
 * - DRY PRINCIPLE: Elimina duplicação de código de logging em toda aplicação
 * - SEPARATION OF CONCERNS: Isola responsabilidade de logging da lógica de negócio
 * - FLEXIBLE OUTPUT: Comportamento adaptativo para CLI vs ambiente Web
 * - AUTOMATED CONTEXT: Captura automaticamente classe e timestamp
 * 
 * MÉTODOS UTILIZADOS:
 * - File I/O Operations: Escrita em arquivo com locking para concorrência
 * - Directory Management: Criação automática de diretórios se necessário
 * - Runtime Detection: Identifica se está executando em CLI ou Web
 * - Method Overloading: Múltiplos métodos especializados (log, erro, operação)
 */

trait Logger {
    
    /**
     * CORE LOGGING: Registro genérico de mensagens
     * PORQUE: Rastreamento de execução e debugging
     * MÉTODO: File append com timestamp e contexto automático
     * SEGURANÇA: FILE_APPEND | LOCK_EX previte corrupção em acesso concorrente
     */
    public function registrarLog(string $mensagem): void {
        $timestamp = date('Y-m-d H:i:s');
        $classe = get_class($this);
        $logEntry = "[$timestamp] [$classe] $mensagem" . PHP_EOL;
        
        // CORREÇÃO: Caminho absoluto mais confiável usando __DIR__
        $logFile = __DIR__ . '/../../logs/sistema.log';
        $logDir = dirname($logFile);
        
        // Cria o diretório de logs se não existir
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
        
        // Também exibe no console (apenas para debug em CLI)
        if (php_sapi_name() === 'cli') {
            echo "LOG: $logEntry";
        }
    }
    
    /**
     * SPECIALIZED LOGGING: Registro de erros específicos
     * PORQUE: Destaque visual para problemas críticos
     * MÉTODO: Delegation com prefixo identificador
     */
    public function registrarErro(string $mensagem): void {
        $this->registrarLog("ERRO: $mensagem");
    }
    
    /**
     * BUSINESS LOGGING: Registro de operações de negócio
     * PORQUE: Auditoria de ações significativas do sistema
     * MÉTODO: Delegation com prefixo identificador
     */
    public function registrarOperacao(string $operacao): void {
        $this->registrarLog("OPERAÇÃO: $operacao");
    }
}
?>