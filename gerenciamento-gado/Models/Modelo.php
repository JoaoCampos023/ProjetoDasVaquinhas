<?php
namespace GerenciamentoGado\Models;

/**
 * Classe abstrata Modelo - Template base para todas as entidades do sistema
 * 
 * PORQUE ESTÁ SENDO FEITO DESSE JEITO:
 * - Template Method Pattern: Define esqueleto comum que subclasses completam
 * - Code Reuse: Propriedades e métodos comuns a todas as entidades
 * - Consistency: Garante que todas as entidades terão ID e timestamps
 * - Enforcement: Força implementação de validação em todas as subclasses
 * 
 * MÉTODOS UTILIZADOS:
 * - Abstract class: Classe parcialmente implementada
 * - Mixed concrete/abstract methods: Combina implementação com contrato
 * - Protected properties: Acesso controlado para subclasses
 */

abstract class Modelo {
    protected $id;
    protected $dataCriacao;
    protected $dataAtualizacao;

    public function getId() {
        return $this->id;
    }

    public function setId($id): void {
        $this->id = $id;
    }

    public function getDataCriacao(): ?\DateTime {
        return $this->dataCriacao;
    }

    public function getDataAtualizacao(): ?\DateTime {
        return $this->dataAtualizacao;
    }

    public function registrarCriacao(): void {
        $this->dataCriacao = new \DateTime();
        $this->dataAtualizacao = new \DateTime();
    }

    public function registrarAtualizacao(): void {
        $this->dataAtualizacao = new \DateTime();
    }

    abstract public function validar(): bool;
}
?>