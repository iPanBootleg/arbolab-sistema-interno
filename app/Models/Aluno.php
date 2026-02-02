<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Aluno extends Model
{
    use SoftDeletes;

    protected $table = 'alunos';

    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'empresa',
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function scopeBusca(Builder $query, ?string $termo): Builder
    {
        if (!$termo) return $query;
        
        return $query->where('nome', 'ilike', "%{$termo}%")
                     ->orWhere('cpf', 'ilike', "%{$termo}%");
    }

    public function scopeComMatriculasAtivas(Builder $query): Builder
    {
        return $query->whereHas('matriculas', fn($q) => $q->where('situacao_matricula', 'regular'));
    }

    public function scopeDeEmpresa(Builder $query, string $empresa): Builder
    {
        return $query->where('empresa', $empresa);
    }

    public function getCpfFormatado(): string
    {
        return substr($this->cpf, 0, 3) . '.' . 
               substr($this->cpf, 3, 3) . '.' . 
               substr($this->cpf, 6, 3) . '-' . 
               substr($this->cpf, 9, 2);
    }

    public function contarMatriculasAtivas(): int
    {
        return $this->matriculas()->where('situacao_matricula', 'regular')->count();
    }

    public function contarMatriculas(): int
    {
        return $this->matriculas()->count();
    }

    /**
     * Método: Calcula valor pendente de pagamentos
     */
    public function totalPendente(): float
    {
        return $this->matriculas()
                    ->join('pagamentos', 'matriculas.id', '=', 'pagamentos.matricula_id')
                    ->where('pagamentos.situacao_pagamento', 'pendente')
                    ->sum('pagamentos.valor');
    }

    public function cursosRealizados()
    {
        return $this->matriculas()
                    ->where('situacao_matricula', 'regular')
                    ->with('curso')
                    ->get()
                    ->pluck('curso');
    }
}
