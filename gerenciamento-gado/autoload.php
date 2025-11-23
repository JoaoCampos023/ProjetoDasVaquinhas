<?php
/**
 * AUTOLOADER PATTERN: Sistema de carregamento automático de classes PHP
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - PSR-4 COMPLIANCE: Segue padrão PSR-4 para autoloading de classes
 * - DEVELOPMENT FLEXIBILITY: Funciona tanto com autoloading padrão quanto carregamento manual
 * - DEBUGGING SUPPORT: Inclui logging para troubleshooting durante desenvolvimento
 * - FALLBACK MECHANISM: Combina autoloading dinâmico com carregamento manual como fallback
 * - PROJECT STRUCTURE AWARENESS: Conhece a estrutura de diretórios do projeto
 * - PERFORMANCE OPTIMIZATION: Carregamento manual evita overhead do autoloader em produção
 * 
 * MÉTODOS UTILIZADOS:
 * - spl_autoload_register: Registra função personalizada no mecanismo de autoload do PHP
 * - Namespace Mapping: Converte namespaces em caminhos de arquivo
 * - Directory Scanning: Varredura recursiva de diretórios para carregamento manual
 * - Error Logging: Registro de falhas para debugging sem quebrar a aplicação
 */

// AUTOLOADER DINÂMICO: Carregamento sob demanda (on-demand)
spl_autoload_register(function ($className) {
    /**
     * CONVERSÃO DE NAMESPACE PARA CAMINHO: Padrão PSR-4
     * PORQUE: Mapear namespaces para estrutura de diretórios física
     * MÉTODO: Remove namespace base e converte \ para /
     * EXEMPLO: GerenciamentoGado\Models\Animal → Models/Animal.php
     */
    
    // Remove o namespace base para criar caminho relativo
    $className = str_replace('GerenciamentoGado\\', '', $className);
    
    // Converte namespace para caminho de arquivo (PSR-4)
    $file = __DIR__ . '/' . str_replace('\\', '/', $className) . '.php';
    
    /**
     * CARREGAMENTO CONDICIONAL: Verifica existência antes de incluir
     * PORQUE: Evitar erros fatal de "class not found" quando arquivo não existe
     * MÉTODO: file_exists() + require_once para garantir inclusão única
     */
    if (file_exists($file)) {
        require_once $file;
    } else {
        // DEBUG MECHANISM: Log para troubleshooting sem interromper execução
        // PORQUE: Identificar problemas de carregamento durante desenvolvimento
        error_log("Arquivo não encontrado: $file para a classe: $className");
    }
});

/**
 * CARREGAMENTO MANUAL: Fallback para garantir todas as classes
 * PORQUE: Garantir que todas as dependências sejam carregadas, mesmo se o autoloader falhar
 * MÉTODO: Varredura manual de todos os diretórios do projeto
 * BENEFÍCIO: Evita problemas de "class not found" em produção
 */
$directories = [
    'Config',           // Configurações e conexões com banco
    'Interfaces',       // Contratos e abstrações
    'Models',           // Modelos de domínio e entidades
    'Repositories/Interfaces', // Interfaces de repositórios
    'Repositories',     // Implementações de repositórios
    'Services',         // Lógica de negócio e casos de uso
    'Traits',           // Reuso horizontal de código
    'Validators',       // Validações de domínio
    'Views'             // Apresentação e templates
];

/**
 * DIRECTORY SCANNING: Varre todos os diretórios do projeto
 * PORQUE: Garantir carregamento completo independente do autoloader
 * MÉTODO: scandir() + pathinfo() para filtrar apenas arquivos PHP
 */
foreach ($directories as $dir) {
    $path = __DIR__ . '/' . $dir;
    
    // Verifica se o diretório existe antes de escanear
    if (is_dir($path)) {
        $files = scandir($path);
        
        /**
         * FILE FILTERING: Carrega apenas arquivos .php
         * PORQUE: Evitar tentar carregar diretórios ou arquivos não-PHP
         * MÉTODO: pathinfo() para extrair extensão do arquivo
         */
        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                require_once $path . '/' . $file;
            }
        }
    }
}
?>