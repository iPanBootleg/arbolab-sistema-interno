<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Pagamento extends Model
{
    use SoftDeletes;

    protected $table = 'pagamentos';

    protected $fillable = [
        'matricula_id',
        'valor',
        'data_vencimento',
        'data_pagamento',
        'situacao_pagamento',
        'observacoes',
    ];

    protected $casts = [
        'data_vencimento' => 'datetime',
        'data_pagamento' => 'datetime',
        'valor' => 'decimal:2',
    ];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }

    /**
     * Scope: Pagamentos em dia (pagos)
     */
    public function scopeEmDia(Builder $query): Builder
    {
        return $query->where('situacao_pagamento', 'em_dia');
    }

    /**
     * Scope: Pagamentos pendentes (não pagos)
     */
    public function scopePendente(Builder $query): Builder
    {
        return $query->where('situacao_pagamento', 'pendente');
    }

    /**
     * Scope: Pagamentos vencidos (data_vencimento < hoje)
     */
    public function scopeVencido(Builder $query): Builder
    {
        return $query->where('situacao_pagamento', 'pendente')
                     ->where('data_vencimento', '<', now());
    }

    /**
     * Scope: Pagamentos próximos a vencer (próximos N dias)
     */
    public function scopeProximoVencimento(Builder $query, int $dias = 7): Builder
    {
        return $query->where('situacao_pagamento', 'pendente')
                     ->where('data_vencimento', '>', now())
                     ->where('data_vencimento', '<=', now()->addDays($dias));
    }

    /**
     * Mutador: Quando marcar como pago, preenche data_pagamento
     */
    public static function booted()
    {
        static::saving(function ($pagamento) {
            if ($pagamento->isDirty('situacao_pagamento') && 
                $pagamento->situacao_pagamento === 'em_dia' && 
                is_null($pagamento->data_pagamento)) {
                $pagamento->data_pagamento = now();
            }
        });
    }

    /**
     * Método: Calcula dias até vencer
     */
    public function diasParaVencer(): int
    {
        return $this->data_vencimento->diffInDays(now(), false);
    }

    /**
     * Método: Verifica se está atrasado
     */
    public function estaAtrasado(): bool
    {
        return $this->situacao_pagamento === 'pendente' && $this->data_vencimento < now();
    }

    /**
     * Método: Verifica se está vencido (pendente ou próximo de vencer)
     */
    public function estaVencido(): bool
    {
        return $this->estaAtrasado();
    }

    /**
     * Método: Formata valor para exibição
     */
    public function getValorFormatado(): string
    {
        return 'R$ ' . number_format($this->valor, 2, ',', '.');
    }

    /**
     * Método: Marca como pago
     */
    public function marcarPago(): self
    {
        $this->update([
            'situacao_pagamento' => 'em_dia',
            'data_pagamento' => now(),
        ]);
        return $this;
    }

    /**
     * Método: Marca como pendente
     */
    public function marcarPendente(): self
    {
        $this->update([
            'situacao_pagamento' => 'pendente',
            'data_pagamento' => null,
        ]);
        return $this;
    }
}
