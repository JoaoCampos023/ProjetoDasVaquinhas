<?php
/**
 * index.php - Sistema Completo de Gerenciamento de Gado
 */

// ========== VERIFICAÇÃO DE EXTENSÕES ========== //

if (!extension_loaded('mysqli')) {
    die("<div style='color: red; padding: 20px; font-family: Arial;'>
        <h2>❌ Extensão MySQLi não está carregada</h2>
        <p>No Laragon, a extensão MySQLi normalmente já vem habilitada.</p>
        <p>Verifique se a extensão está ativa no php.ini:</p>
        <code>extension=mysqli</code>
    </div>");
}

if (!extension_loaded('pdo')) {
    die("<div style='color: red; padding: 20px; font-family: Arial;'>
        <h2>❌ Extensão PDO não está carregada</h2>
        <p>O PDO é necessário para as novas funcionalidades do sistema.</p>
        <p>Verifique se a extensão está ativa no php.ini:</p>
        <code>extension=pdo</code>
        <code>extension=pdo_mysql</code>
    </div>");
}

// ========== CARREGAMENTO MANUAL GARANTIDO ========== //

// Lista de TODOS os arquivos necessários na ordem correta
$arquivos = [
    // Configuração
    'Config/Database.php',
    'Config/PDOConnection.php',
    
    // Interfaces
    'Interfaces/Autenticavel.php',
    'Interfaces/Exportavel.php',
    'Interfaces/Repositorio.php',
    
    // Traits
    'Traits/Logger.php',
    'Traits/Auditoria.php',
    'Traits/JsonExport.php',
    'Traits/CsvExport.php',
    
    // Models base
    'Models/Modelo.php',
    'Models/Animal.php',
    'Models/ProducaoLeite.php',
    'Models/Relatorio.php',
    'Models/Usuario.php',
    'Models/Vaca.php',
    
    // Interfaces dos Repositories
    'Repositories/Interfaces/IAnimalRepository.php',
    'Repositories/Interfaces/IProducaoLeiteRepository.php',
    
    // Repositories
    'Repositories/AnimalRepository.php',
    'Repositories/AnimalPDORepository.php',
    'Repositories/ProducaoLeiteRepository.php',
    'Repositories/ProducaoLeitePDORepository.php',
    
    // Validators
    'Validators/AnimalValidator.php',
    
    // Services
    'Services/AnimalService.php',
    'Services/ProducaoLeiteService.php',
    'Services/VacaService.php',
    
    // Views
    'Views/MenuPrincipal.php'
];

// Carrega cada arquivo manualmente
foreach ($arquivos as $arquivo) {
    if (!file_exists($arquivo)) {
        die("<div style='color: red; padding: 20px; font-family: Arial;'>
            <h2>❌ Arquivo não encontrado: $arquivo</h2>
            <p>Verifique se a estrutura de diretórios está correta.</p>
        </div>");
    }
    require_once $arquivo;
}

// ========== CONFIGURAÇÃO DE AMBIENTE ========== //

if (!is_dir('logs')) {
    mkdir('logs', 0755, true);
    file_put_contents('logs/README.txt', 
        "SISTEMA DE LOGS - GERENCIAMENTO DE GADO\n" .
        "========================================\n\n" .
        "sistema.log - Logs gerais de operação do sistema\n" .
        "auditoria.log - Registros de ações de usuários para segurança\n\n" .
        "Estes arquivos são gerados automaticamente pelo sistema.\n" .
        "Não modifique manualmente para manter a integridade dos logs.\n"
    );
}

// ========== INICIALIZAÇÃO DO SISTEMA ========== //

$mensagem = "";
$tipoMensagem = "";
$sistemaPronto = false;

try {
    // ========== INICIALIZAÇÃO SILENCIOSA DO SISTEMA ========== //
    // Todas as funcionalidades estão carregadas e prontas para uso
    
    // ========== CONFIGURAÇÃO DOS SERVIÇOS PRINCIPAIS ========== //
    
    $animalRepository = new GerenciamentoGado\Repositories\AnimalPDORepository();
    $producaoRepository = new GerenciamentoGado\Repositories\ProducaoLeitePDORepository();
    $validator = new GerenciamentoGado\Validators\AnimalValidator();

    $animalService = new GerenciamentoGado\Services\AnimalService($animalRepository, $validator);
    $producaoService = new GerenciamentoGado\Services\ProducaoLeiteService($producaoRepository, $animalRepository);
    $vacaService = new GerenciamentoGado\Services\VacaService($animalRepository);
    
    $sistemaPronto = true;
    
} catch (Exception $e) {
    $mensagem = "❌ Erro crítico na inicialização do sistema: " . $e->getMessage();
    $tipoMensagem = "error";
    $sistemaPronto = false;
    
    error_log("ERRO INICIALIZAÇÃO: " . $e->getMessage());
    error_log("Arquivo: " . $e->getFile() . " Linha: " . $e->getLine());
    error_log("Trace: " . $e->getTraceAsString());
}

// ========== PROCESSAMENTO DE FORMULÁRIOS ========== //

if ($_POST && $sistemaPronto) {
    try {
        if (isset($_POST['cadastrar_animal'])) {
            $animal = new GerenciamentoGado\Models\Animal(
                intval($_POST['brinco']),
                trim($_POST['nome']),
                \DateTime::createFromFormat('Y-m-d', $_POST['data_nascimento']),
                $_POST['sexo'],
                trim($_POST['raca']),
                intval($_POST['brinco_mae']),
                intval($_POST['brinco_pai']),
                floatval($_POST['peso'])
            );
            $animalService->cadastrarAnimal($animal);
            $mensagem = "✅ Animal cadastrado com sucesso!";
            $tipoMensagem = "success";
        }

        if (isset($_POST['registrar_producao'])) {
            $producao = new GerenciamentoGado\Models\ProducaoLeite(
                intval($_POST['brinco_animal']),
                \DateTime::createFromFormat('Y-m-d', $_POST['data_producao']),
                floatval($_POST['quantidade_manha']),
                floatval($_POST['quantidade_tarde']),
                trim($_POST['observacoes'])
            );
            $producaoService->registrarProducao($producao);
            $mensagem = "✅ Produção registrada: " . $producao->getTotalDia() . " litros";
            $tipoMensagem = "success";
        }

        if (isset($_POST['editar_animal'])) {
            $animal = new GerenciamentoGado\Models\Animal(
                intval($_POST['brinco']),
                trim($_POST['nome']),
                \DateTime::createFromFormat('Y-m-d', $_POST['data_nascimento']),
                $_POST['sexo'],
                trim($_POST['raca']),
                intval($_POST['brinco_mae']),
                intval($_POST['brinco_pai']),
                floatval($_POST['peso'])
            );
            $animalService->atualizarAnimal($animal);
            $mensagem = "✅ Animal atualizado com sucesso!";
            $tipoMensagem = "success";
        }

    } catch (Exception $ex) {
        $mensagem = "❌ Erro: " . $ex->getMessage();
        $tipoMensagem = "error";
    }
}

// ========== PROCESSAMENTO DE AÇÕES VIA GET ========== //

if (isset($_GET['excluir_animal']) && $sistemaPronto) {
    try {
        $brinco = intval($_GET['excluir_animal']);
        $animalService->removerAnimal($brinco);
        $mensagem = "✅ Animal excluído com sucesso!";
        $tipoMensagem = "success";
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $mensagem = "❌ Erro ao excluir animal: " . $e->getMessage();
        $tipoMensagem = "error";
    }
}

// ========== CARREGAMENTO DE DADOS PARA EXIBIÇÃO ========== //

try {
    if ($sistemaPronto) {
        $animais = $animalService->listarAnimais();
        $producoes = $producaoService->obterTodasProducoes();
        $producaoPorAnimal = $producaoService->calcularTotalProducaoPorAnimal();
        
        $femeas = array_filter($animais, function($animal) {
            return $animal->sexo === 'F';
        });
        
        $relatorioEficiencia = $vacaService->gerarRelatorioEficiencia();
        
    } else {
        $animais = [];
        $producoes = [];
        $producaoPorAnimal = [];
        $femeas = [];
        $relatorioEficiencia = [
            'total_animais' => 0,
            'total_femeas' => 0,
            'vacas_lactantes' => 0,
            'eficiencia_media' => 0,
            'producao_estimada_total' => 0,
            'detalhes' => []
        ];
    }
} catch (Exception $e) {
    $mensagem = "⚠️ Aviso: Erro ao carregar alguns dados: " . $e->getMessage();
    $tipoMensagem = "error";
    error_log("ERRO CARREGAMENTO DADOS: " . $e->getMessage());
    
    $animais = [];
    $producoes = [];
    $producaoPorAnimal = [];
    $femeas = [];
    $relatorioEficiencia = [
        'total_animais' => 0,
        'total_femeas' => 0,
        'vacas_lactantes' => 0,
        'eficiencia_media' => 0,
        'producao_estimada_total' => 0,
        'detalhes' => []
    ];
}

// ========== CONTROLE DE ABA ATIVA ========== //

$aba_ativa = 'inicio';
if (isset($_GET['aba'])) {
    $aba_ativa = $_GET['aba'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gerenciamento de Gado</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; color: #333; line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        header { 
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white; 
            padding: 2rem 1rem; 
            text-align: center; 
            margin-bottom: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        header h1 { 
            font-size: 2.5rem; 
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .db-info { 
            background: rgba(255,255,255,0.2); 
            padding: 0.75rem; 
            border-radius: 25px; 
            margin-top: 1rem;
            display: inline-block;
            font-size: 0.9rem;
        }
        
        .card { 
            background: white; 
            border-radius: 10px; 
            padding: 1.5rem; 
            margin-bottom: 1.5rem; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #3498db;
        }
        
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50; }
        input, select, textarea { 
            width: 100%; 
            padding: 0.75rem; 
            border: 2px solid #e9ecef; 
            border-radius: 5px; 
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        button { 
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white; 
            border: none; 
            padding: 0.75rem 1.5rem; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #27ae60, #229954);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }
        
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 1rem;
            border-left: 4px solid #27ae60;
        }
        
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 1rem;
            border-left: 4px solid #e74c3c;
        }
        
        .warning { 
            background: #fff3cd; 
            color: #856404; 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 1rem;
            border-left: 4px solid #ffc107;
        }
        
        .tabs { 
            display: flex; 
            margin-bottom: 2rem; 
            border-bottom: 2px solid #dee2e6;
            flex-wrap: wrap;
        }
        
        .tab { 
            padding: 1rem 1.5rem; 
            cursor: pointer; 
            border: none;
            background: none;
            font-weight: 600;
            color: #6c757d;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }
        
        .tab:hover {
            color: #3498db;
            background: #f8f9fa;
        }
        
        .tab.active { 
            color: #3498db;
            border-bottom: 3px solid #3498db;
            background: white;
        }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 1rem;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        th, td { 
            padding: 1rem; 
            text-align: left; 
            border-bottom: 1px solid #dee2e6; 
        }
        
        th { 
            background: #f8f9fa; 
            font-weight: 600;
            color: #2c3e50;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 1.5rem; 
            margin-bottom: 2rem; 
        }
        
        .stat-card { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            text-align: center; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-top: 4px solid #3498db;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number { 
            font-size: 2.5rem; 
            font-weight: bold; 
            color: #3498db; 
            margin-bottom: 0.5rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #bdc3c7;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
        }
        
        .progress-bar {
            background: #e9ecef;
            border-radius: 10px;
            height: 20px;
            margin: 5px 0;
            overflow: hidden;
        }
        
        .progress-fill {
            background: #3498db;
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .tabs { flex-direction: column; }
            .tab { text-align: center; }
            .stats { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header>
        <h1>🐄 Sistema de Gerenciamento de Gado</h1>
        <div class="db-info">
            ✅ Conectado ao MySQL - Banco: gerenciamento_gado
        </div>
    </header>

    <div class="container">
        <?php if (!$sistemaPronto): ?>
            <div class="error">
                <h3>❌ Sistema Não Inicializado</h3>
                <p>O sistema encontrou um erro crítico durante a inicialização. Verifique a configuração do banco de dados e as permissões.</p>
                <p><strong>Detalhes:</strong> <?php echo $mensagem; ?></p>
            </div>
        <?php endif; ?>

        <?php if ($mensagem && $sistemaPronto): ?>
            <div class="<?php echo $tipoMensagem === 'success' ? 'success' : ($tipoMensagem === 'warning' ? 'warning' : 'error'); ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <?php if ($sistemaPronto): ?>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($animais); ?></div>
                <div>Total de Animais</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($femeas); ?></div>
                <div>Vacas (Fêmeas)</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($producoes); ?></div>
                <div>Registros de Produção</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format(array_sum($producaoPorAnimal), 1); ?>L</div>
                <div>Total de Leite Produzido</div>
            </div>
        </div>

        <div class="tabs">
            <button class="tab <?php echo $aba_ativa === 'inicio' ? 'active' : ''; ?>" onclick="openTab('inicio')">🏠 Início</button>
            <button class="tab <?php echo $aba_ativa === 'animais' ? 'active' : ''; ?>" onclick="openTab('animais')">🐮 Animais</button>
            <button class="tab <?php echo $aba_ativa === 'producao' ? 'active' : ''; ?>" onclick="openTab('producao')">🥛 Produção</button>
            <button class="tab <?php echo $aba_ativa === 'relatorios' ? 'active' : ''; ?>" onclick="openTab('relatorios')">📊 Relatórios</button>
            <button class="tab <?php echo $aba_ativa === 'eficiencia' ? 'active' : ''; ?>" onclick="openTab('eficiencia')">📈 Eficiência</button>
            <button class="tab <?php echo $aba_ativa === 'cadastrar' ? 'active' : ''; ?>" onclick="openTab('cadastrar')">➕ Cadastrar Animal</button>
            <button class="tab <?php echo $aba_ativa === 'registrar' ? 'active' : ''; ?>" onclick="openTab('registrar')">📝 Registrar Produção</button>
        </div>

        <!-- Tab: Início -->
        <div id="inicio" class="tab-content <?php echo $aba_ativa === 'inicio' ? 'active' : ''; ?>">
            <div class="card">
                <h2>Bem-vindo ao Sistema de Gerenciamento de Gado</h2>
                <p>Sistema completo para gestão de rebanho bovino com controle de produção de leite.</p>
                
                <?php if (empty($animais)): ?>
                    <div class="empty-state">
                        <div>📝</div>
                        <h3>Nenhum animal cadastrado</h3>
                        <p>Comece cadastrando seu primeiro animal no sistema.</p>
                        <button onclick="openTab('cadastrar')" class="btn-success" style="margin-top: 1rem;">
                            ➕ Cadastrar Primeiro Animal
                        </button>
                    </div>
                <?php else: ?>
                    <div class="success">
                        <strong>✅ Sistema carregado com sucesso!</strong> 
                        <?php echo count($animais); ?> animais cadastrados, 
                        <?php echo count($producoes); ?> registros de produção.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Lista de Animais -->
        <div id="animais" class="tab-content <?php echo $aba_ativa === 'animais' ? 'active' : ''; ?>">
            <div class="card">
                <h2>Lista de Animais Cadastrados</h2>
                
                <?php if (empty($animais)): ?>
                    <div class="empty-state">
                        <div>🐄</div>
                        <h3>Nenhum animal cadastrado</h3>
                        <p>Cadastre seu primeiro animal para começar.</p>
                        <button onclick="openTab('cadastrar')" class="btn-success" style="margin-top: 1rem;">
                            ➕ Cadastrar Animal
                        </button>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Brinco</th>
                                <th>Nome</th>
                                <th>Nascimento</th>
                                <th>Sexo</th>
                                <th>Raça</th>
                                <th>Peso (kg)</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($animais as $animal): ?>
                            <tr>
                                <td><strong><?php echo $animal->brinco; ?></strong></td>
                                <td><?php echo htmlspecialchars($animal->nome); ?></td>
                                <td><?php echo $animal->dataNascimento->format('d/m/Y'); ?></td>
                                <td>
                                    <span style="color: <?php echo $animal->sexo === 'F' ? '#e74c3c' : '#3498db'; ?>">
                                        <?php echo $animal->sexo === 'F' ? '♀ Fêmea' : '♂ Macho'; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($animal->raca); ?></td>
                                <td><?php echo number_format($animal->peso, 1); ?></td>
                                <td class="action-buttons">
                                    <button onclick="editarAnimal(<?php echo $animal->brinco; ?>)" class="btn-sm">
                                        ✏️ Editar
                                    </button>
                                    <button onclick="excluirAnimal(<?php echo $animal->brinco; ?>, '<?php echo htmlspecialchars($animal->nome); ?>')" class="btn-sm btn-danger">
                                        🗑️ Excluir
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Produção -->
        <div id="producao" class="tab-content <?php echo $aba_ativa === 'producao' ? 'active' : ''; ?>">
            <div class="card">
                <h2>Registros de Produção de Leite</h2>
                
                <?php if (empty($producoes)): ?>
                    <div class="empty-state">
                        <div>🥛</div>
                        <h3>Nenhuma produção registrada</h3>
                        <p>Registre a primeira produção de leite.</p>
                        <button onclick="openTab('registrar')" class="btn-success" style="margin-top: 1rem;">
                            📝 Registrar Produção
                        </button>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Brinco</th>
                                <th>Manhã (L)</th>
                                <th>Tarde (L)</th>
                                <th>Total (L)</th>
                                <th>Observações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($producoes as $producao): ?>
                            <tr>
                                <td><?php echo $producao->dataProducao->format('d/m/Y'); ?></td>
                                <td><strong><?php echo $producao->brincoAnimal; ?></strong></td>
                                <td><?php echo number_format($producao->quantidadeManha, 1); ?></td>
                                <td><?php echo number_format($producao->quantidadeTarde, 1); ?></td>
                                <td><strong><?php echo number_format($producao->getTotalDia(), 1); ?></strong></td>
                                <td><?php echo htmlspecialchars($producao->observacoes); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Relatórios -->
        <div id="relatorios" class="tab-content <?php echo $aba_ativa === 'relatorios' ? 'active' : ''; ?>">
            <div class="card">
                <h2>Total de Produção por Animal</h2>
                
                <?php if (empty($producaoPorAnimal)): ?>
                    <div class="empty-state">
                        <div>📊</div>
                        <h3>Nenhum dado de produção</h3>
                        <p>Registre produções para ver os relatórios.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Brinco</th>
                                <th>Nome</th>
                                <th>Total Produzido (L)</th>
                                <th>Média por Dia (L)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($producaoPorAnimal as $brinco => $total): ?>
                            <?php 
                                $animal = $animalService->obterAnimal($brinco);
                                $producoesAnimal = $producaoService->obterProducoesPorAnimal($brinco);
                                $media = count($producoesAnimal) > 0 ? $total / count($producoesAnimal) : 0;
                            ?>
                            <tr>
                                <td><strong><?php echo $brinco; ?></strong></td>
                                <td><?php echo $animal ? htmlspecialchars($animal->nome) : 'Desconhecido'; ?></td>
                                <td><strong><?php echo number_format($total, 1); ?>L</strong></td>
                                <td><?php echo number_format($media, 1); ?>L/dia</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Eficiência -->
        <div id="eficiencia" class="tab-content <?php echo $aba_ativa === 'eficiencia' ? 'active' : ''; ?>">
            <div class="card">
                <h2>Relatório de Eficiência do Rebanho</h2>
                <p>Análise de eficiência produtiva do rebanho.</p>
                
                <?php if (empty($relatorioEficiencia['detalhes'])): ?>
                    <div class="empty-state">
                        <div>📈</div>
                        <h3>Nenhum dado de eficiência disponível</h3>
                        <p>Cadastre animais para gerar relatórios de eficiência.</p>
                        <button onclick="openTab('cadastrar')" class="btn-success" style="margin-top: 1rem;">
                            ➕ Cadastrar Animal
                        </button>
                    </div>
                <?php else: ?>
                    
                    <div class="stats">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $relatorioEficiencia['total_animais']; ?></div>
                            <div>Total de Animais</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $relatorioEficiencia['total_femeas']; ?></div>
                            <div>Fêmeas</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $relatorioEficiencia['vacas_lactantes']; ?></div>
                            <div>Vacas Lactantes</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo number_format($relatorioEficiencia['eficiencia_media'] * 100, 1); ?>%</div>
                            <div>Eficiência Média</div>
                        </div>
                    </div>

                    <?php if ($relatorioEficiencia['producao_estimada_total'] > 0): ?>
                        <div class="success" style="margin: 1rem 0;">
                            <strong>📊 Produção Total Estimada:</strong> 
                            <?php echo number_format($relatorioEficiencia['producao_estimada_total'], 1); ?> litros/dia
                        </div>
                    <?php endif; ?>

                    <h3>Detalhes por Animal</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Brinco</th>
                                <th>Nome</th>
                                <th>Idade</th>
                                <th>Categoria</th>
                                <th>Eficiência</th>
                                <th>Produção Est.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($relatorioEficiencia['detalhes'] as $detalhe): ?>
                            <tr>
                                <td><strong><?php echo $detalhe['brinco']; ?></strong></td>
                                <td><?php echo htmlspecialchars($detalhe['nome']); ?></td>
                                <td><?php echo $detalhe['idade']; ?> anos</td>
                                <td><?php echo $detalhe['categoria']; ?></td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $detalhe['eficiencia'] * 100; ?>%"></div>
                                    </div>
                                    <?php echo number_format($detalhe['eficiencia'] * 100, 1); ?>%
                                </td>
                                <td>
                                    <?php if (isset($detalhe['producao_estimada'])): ?>
                                        <strong><?php echo number_format($detalhe['producao_estimada'], 1); ?>L/dia</strong>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Cadastrar Animal -->
        <div id="cadastrar" class="tab-content <?php echo $aba_ativa === 'cadastrar' ? 'active' : ''; ?>">
            <div class="card">
                <h2>Cadastrar Novo Animal</h2>
                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="brinco">Número do Brinco *</label>
                            <input type="number" id="brinco" name="brinco" required min="1" placeholder="Ex: 1001">
                        </div>
                        
                        <div class="form-group">
                            <label for="nome">Nome do Animal *</label>
                            <input type="text" id="nome" name="nome" required placeholder="Ex: Mimosa">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="data_nascimento">Data de Nascimento *</label>
                            <input type="date" id="data_nascimento" name="data_nascimento" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="sexo">Sexo *</label>
                            <select id="sexo" name="sexo" required>
                                <option value="">Selecione...</option>
                                <option value="F">♀ Fêmea</option>
                                <option value="M">♂ Macho</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="peso">Peso (kg) *</label>
                            <input type="number" id="peso" name="peso" step="0.1" required min="0.1" placeholder="Ex: 550.5">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="raca">Raça *</label>
                        <input type="text" id="raca" name="raca" required placeholder="Ex: Holandesa">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="brinco_mae">Brinco da Mãe (opcional)</label>
                            <input type="number" id="brinco_mae" name="brinco_mae" min="0" value="0" placeholder="0 se não conhecido">
                        </div>
                        
                        <div class="form-group">
                            <label for="brinco_pai">Brinco do Pai (opcional)</label>
                            <input type="number" id="brinco_pai" name="brinco_pai" min="0" value="0" placeholder="0 se não conhecido">
                        </div>
                    </div>

                    <button type="submit" name="cadastrar_animal" class="btn-success">
                        💾 Cadastrar Animal
                    </button>
                </form>
            </div>
        </div>

        <!-- Tab: Registrar Produção -->
        <div id="registrar" class="tab-content <?php echo $aba_ativa === 'registrar' ? 'active' : ''; ?>">
            <div class="card">
                <h2>Registrar Produção de Leite</h2>
                
                <?php if (empty($femeas)): ?>
                    <div class="empty-state">
                        <div>🐄</div>
                        <h3>Nenhuma vaca cadastrada</h3>
                        <p>Cadastre primeiro uma fêmea para registrar produção.</p>
                        <button onclick="openTab('cadastrar')" class="btn-success" style="margin-top: 1rem;">
                            ➕ Cadastrar Animal
                        </button>
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label for="brinco_animal">Animal *</label>
                                <select id="brinco_animal" name="brinco_animal" required>
                                    <option value="">Selecione um animal...</option>
                                    <?php foreach ($femeas as $animal): ?>
                                        <option value="<?php echo $animal->brinco; ?>">
                                            <?php echo $animal->brinco . ' - ' . htmlspecialchars($animal->nome) . ' (' . htmlspecialchars($animal->raca) . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="data_producao">Data da Produção *</label>
                                <input type="date" id="data_producao" name="data_producao" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label for="quantidade_manha">Quantidade Manhã (litros) *</label>
                                <input type="number" id="quantidade_manha" name="quantidade_manha" step="0.1" required min="0" placeholder="Ex: 12.5">
                            </div>
                            
                            <div class="form-group">
                                <label for="quantidade_tarde">Quantidade Tarde (litros) *</label>
                                <input type="number" id="quantidade_tarde" name="quantidade_tarde" step="0.1" required min="0" placeholder="Ex: 10.8">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="observacoes">Observações</label>
                            <textarea id="observacoes" name="observacoes" rows="3" placeholder="Ex: Produção normal, animal saudável..."></textarea>
                        </div>

                        <button type="submit" name="registrar_producao" class="btn-success">
                            💾 Registrar Produção
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <?php endif; // Fim do if $sistemaPronto ?>
    </div>

    <script>
        function openTab(tabName) {
            // Atualiza a URL sem recarregar a página
            history.replaceState(null, null, '?aba=' + tabName);
            
            // Esconde todas as tabs
            var tabs = document.getElementsByClassName('tab-content');
            for (var i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove('active');
            }

            // Remove active de todas as tabs
            var tabButtons = document.getElementsByClassName('tab');
            for (var i = 0; i < tabButtons.length; i++) {
                tabButtons[i].classList.remove('active');
            }

            // Mostra a tab selecionada
            document.getElementById(tabName).classList.add('active');
            
            // Ativa o botão da tab
            event.currentTarget.classList.add('active');
        }

        function editarAnimal(brinco) {
            // Redireciona para a aba de cadastro com parâmetro de edição
            window.location.href = '?aba=cadastrar&editar=' + brinco;
        }

        function excluirAnimal(brinco, nome) {
            if (confirm('Tem certeza que deseja excluir o animal "' + nome + '" (Brinco: ' + brinco + ')?\n\nEsta ação não pode ser desfeita!')) {
                window.location.href = '?excluir_animal=' + brinco;
            }
        }

        // Abre a tab baseada no parâmetro da URL
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const aba = urlParams.get('aba');
            if (aba) {
                openTab(aba);
            }
        });
    </script>
</body>
</html>