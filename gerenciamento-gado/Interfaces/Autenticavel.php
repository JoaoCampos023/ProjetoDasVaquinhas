<?php
namespace GerenciamentoGado\Interfaces;

/**
 * Interface Autenticavel - Define contrato para classes que precisam de autenticação
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Segregação de Interface (princípio SOLID): Separa responsabilidades de autenticação
 * - Polimorfismo: Permite tratar diferentes tipos de usuários de forma uniforme
 * - Contrato claro: Garante que todas as classes autenticáveis terão login/logout
 * 
 * MÉTODOS UTILIZADOS:
 * - Interface pattern: Define apenas assinaturas sem implementação
 * - Type hints: Garante tipagem correta nos retornos
 */

interface Autenticavel {
    public function login(): bool;
    public function logout(): bool;
}
?>