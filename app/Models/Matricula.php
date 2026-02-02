<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Matricula extends Model
{
    use SoftDeletes;

    protected $table = 'matriculas';

    protected $fillable = [
        'aluno_id',
        'curso_id',
        'turma_id',
        'data_matricula',
        'situacao_matricula',
        'cancelada_em',
        'cancelada_por',
    ];

    protected $casts = [
        'data_matricula' => 'datetime',
        'cancelada_em' => 'datetime',
    ];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class);
    }

    public function certificado()
    {
        return $this->hasOne(Certificado::class);
    }

    /**
     * Scope: Matrículas ativas (regular)
     */
    public function scopeAtiva(Builder $query): Builder
    {
        return $query->where('situacao_matricula', 'regular');
    }

    /**
     * Scope: Matrículas canceladas
     */
    public function scopeCancelada(Builder $query): Builder
    {
        return $query->where('situacao_matricula', 'cancelada');
    }

    /**
     * Scope: Matrículas trancadas
     */
    public function scopeTrancada(Builder $query): Builder
    {
        return $query->where('situacao_matricula', 'trancada');
    }

    /**
     * Scope: Com eager loading de relacionamentos principais
     */
    public function scopeComDetalhes(Builder $query): Builder
    {
        return $query->with(['aluno', 'curso', 'turma', 'pagamentos', 'certificado']);
    }

    /**
     * Scope: Matrículas com pagamentos pendentes
     */
    public function scopeComPendencias(Builder $query): Builder
    {
        return $query->where('situacao_matricula', 'regular')
                     ->whereHas('pagamentos', function ($q) {
                         $q->where('situacao_pagamento', 'pendente');
                     });
    }

    public function cancelar($admin_name = 'Admin')
    {
        $this->update([
            'situacao_matricula' => 'cancelada',
            'cancelada_em' => now(),
            'cancelada_por' => $admin_name,
        ]);
        return $this;
    }

    public function trancar($admin_name = 'Admin')
    {
        $this->update([
            'situacao_matricula' => 'trancada',
            'cancelada_em' => now(),
            'cancelada_por' => $admin_name,
        ]);
        return $this;
    }

    public function reativar()
    {
        $this->update([
            'situacao_matricula' => 'regular',
            'cancelada_em' => null,
            'cancelada_por' => null,
        ]);
        return $this;
    }

    /**
     * Método: Calcula tempo de matrícula em dias
     */
    public function diasMatriculado(): int
    {
        return $this->data_matricula->diffInDays(now());
    }

    /**
     * Método: Verifica se tem certificado
     */
    public function temCertificado(): bool
    {
        return $this->certificado()->exists();
    }

    /**
     * Método: Calcula valor total de pagamentos pendentes
     */
    public function valorPendente(): float
    {
        return $this->pagamentos()
                    ->where('situacao_pagamento', 'pendente')
                    ->sum('valor');
    }

    /**
     * Método: Calcula valor total pago
     */
    public function valorPago(): float
    {
        return $this->pagamentos()
                    ->where('situacao_pagamento', 'em_dia')
                    ->sum('valor');
    }

    /**
     * Método: Calcula valor total de todas as parcelas
     */
    public function valorTotal(): float
    {
        return $this->pagamentos()->sum('valor');
    }

    /**
     * Método: Percentual de pagamento
     */
    public function percentualPago(): float
    {
        $total = $this->valorTotal();
        if ($total == 0) return 0;
        return ($this->valorPago() / $total) * 100;
    }

    /**
     * Método: Verifica se está em dia (todos os pagamentos pagos)
     */
    public function estaEmDia(): bool
    {
        $pagamentos = $this->pagamentos()->get();
        return $pagamentos->count() === 0 || 
               $pagamentos->every(fn($p) => $p->situacao_pagamento === 'em_dia');
    }
}
