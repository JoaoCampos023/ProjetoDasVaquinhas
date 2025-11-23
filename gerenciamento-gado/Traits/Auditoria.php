<?php
namespace GerenciamentoGado\Traits;

/**
 * TRAIT PATTERN: Auditoria - Rastreamento especializado de ações de usuários
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - COMPLIANCE REQUIREMENTS: Atende regulamentações de rastreabilidade
 * - SECURITY AUDIT TRAIL: Registro investigativo para ações sensíveis
 * - USER ACTION TRACKING: Associa explicitamente ações a usuários específicos
 * - SEPARATION FROM LOGGING: Diferente de logging geral - foco em accountability
 * - NON-INVASIVE: Adiciona funcionalidade sem alterar lógica principal das classes
 * 
 * MÉTODOS UTILIZADOS:
 * - Specialized Trait: Foco específico em auditoria vs logging geral
 * - User Context: Exige parâmetro de usuário explicitamente
 * - Separate Log File: Isola logs de auditoria dos logs do sistema
 */

trait Auditoria {
    
    /**
     * AUDIT TRAIL: Registro de ações com contexto de usuário
     * PORQUE: Rastreabilidade e compliance com políticas de segurança
     * MÉTODO: Log especializado em arquivo separado com formato específico
     * DIFERENCIAL: Exige identificação explícita do usuário responsável
     */
    public function registrarAcao(string $usuario, string $acao): void {
        $timestamp = date('Y-m-d H:i:s');
        $auditEntry = "[$timestamp] AUDITORIA: $usuario - $acao\n";
        
        $auditFile = __DIR__ . '/../../logs/auditoria.log';
        $auditDir = dirname($auditFile);
        
        if (!is_dir($auditDir)) {
            mkdir($auditDir, 0777, true);
        }
        
        file_put_contents($auditFile, $auditEntry, FILE_APPEND | LOCK_EX);
    }
}
?>