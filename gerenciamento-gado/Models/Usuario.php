<?php
namespace GerenciamentoGado\Models;

use GerenciamentoGado\Interfaces\Autenticavel;
use GerenciamentoGado\Traits\Logger;

/**
 * Classe Usuario - Implementa usuário do sistema com autenticação e auditoria
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Interface Implementation: Cumpre contrato Autenticavel de forma concreta
 * - Trait Composition: Adiciona funcionalidades cross-cutting sem herança múltipla
 * - Security First: Hash de senha nativo do PHP com algoritmo forte
 * - Audit Trail: Rastreamento completo de ações de login/logout
 * - Role-based Access: Suporte a diferentes níveis de acesso
 * 
 * MÉTODOS UTILIZADOS:
 * - Password hashing: Bcrypt via password_hash()
 * - Trait composition: Multiple trait usage
 * - Interface implementation: Concrete method definitions
 * - Audit logging: Automatic action tracking
 */

class Usuario implements Autenticavel {
    use Logger;

    public $id;
    public $nome;
    public $email;
    public $senha;
    public $tipo;
    public $dataCriacao;
    public $ultimoLogin;

    public function __construct($nome, $email, $senha, $tipo = 'usuario') {
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = password_hash($senha, PASSWORD_DEFAULT);
        $this->tipo = $tipo;
        $this->dataCriacao = new \DateTime();
        
        $this->registrarLog("Usuário '{$nome}' criado");
    }

    public function login(): bool {
        session_start();
        $_SESSION['usuario'] = [
            'id' => $this->id,
            'nome' => $this->nome,
            'email' => $this->email,
            'tipo' => $this->tipo
        ];
        
        $this->ultimoLogin = new \DateTime();
        $this->registrarLog("Usuário {$this->email} fez login");
        
        return true;
    }

    public function logout(): bool {
        session_start();
        session_unset();
        session_destroy();
        
        $this->registrarLog("Usuário {$this->email} fez logout");
        return true;
    }

    public function verificarSenha($senha): bool {
        return password_verify($senha, $this->senha);
    }

    public function isAdmin(): bool {
        return $this->tipo === 'admin';
    }

    public function validar(): bool {
        if (empty($this->nome)) {
            throw new \InvalidArgumentException("Nome é obrigatório");
        }
        if (empty($this->email) || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Email inválido");
        }
        if (empty($this->senha)) {
            throw new \InvalidArgumentException("Senha é obrigatória");
        }
        return true;
    }
}
?>