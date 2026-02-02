<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Turma extends Model
{
    use SoftDeletes;

    protected $table = 'turmas';

    protected $fillable = [
        'curso_id',
        'nome',
        'data_inicio',
        'data_conclusao',
        'status',
    ];

    protected $casts = [
        'data_inicio' => 'datetime',
        'data_conclusao' => 'datetime',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    /**
     * Scope: Apenas turmas abertas
     */
    public function scopeAberta(Builder $query): Builder
    {
        return $query->where('status', 'aberta');
    }

    /**
     * Scope: Apenas turmas encerradas
     */
    public function scopeEncerrada(Builder $query): Builder
    {
        return $query->where('status', 'encerrada');
    }

    /**
     * Scope: Apenas turmas canceladas
     */
    public function scopeCancelada(Builder $query): Builder
    {
        return $query->where('status', 'cancelada');
    }

    /**
     * Scope: Turmas ordenadas por data de início (mais recentes primeiro)
     */
    public function scopeOrdenadas(Builder $query): Builder
    {
        return $query->orderBy('data_inicio', 'desc');
    }

    /**
     * Scope: Com contagem de matrículas ativas
     */
    public function scopeComMatriculasAtivas(Builder $query): Builder
    {
        return $query->withCount(['matriculas' => fn($q) => $q->where('situacao_matricula', 'regular')]);
    }

    /**
     * Scope: Turmas que começam em intervalo de datas
     */
    public function scopeEntreDatas(Builder $query, $dataInicio, $dataFim): Builder
    {
        return $query->whereBetween('data_inicio', [$dataInicio, $dataFim]);
    }

    /**
     * Método: Verifica se turma está em andamento
     */
    public function estaEmAndamento(): bool
    {
        return $this->status === 'aberta' && 
               $this->data_inicio <= now() && 
               $this->data_conclusao >= now();
    }

    /**
     * Método: Verifica se pode receber novas matrículas
     */
    public function podeReceberMatriculas(): bool
    {
        return $this->status === 'aberta' && $this->data_inicio > now();
    }

    /**
     * Método: Calcula duração em dias
     */
    public function duracaoEmDias(): int
    {
        return $this->data_inicio->diffInDays($this->data_conclusao);
    }

    /**
     * Método: Conta alunosmatricjados ativos
     */
    public function contarAlunosAtivos(): int
    {
        return $this->matriculas()->where('situacao_matricula', 'regular')->count();
    }

    /**
     * Método: Calcula percentual de conclusão (baseado na data)
     */
    public function percentualConclusao(): float
    {
        $dataInicio = $this->data_inicio->timestamp;
        $dataFim = $this->data_conclusao->timestamp;
        $agora = now()->timestamp;

        if ($agora < $dataInicio) return 0;
        if ($agora > $dataFim) return 100;

        return (($agora - $dataInicio) / ($dataFim - $dataInicio)) * 100;
    }

    /**
     * Método: Calcula dias até conclusão
     */
    public function diasAteConclusao(): int
    {
        return $this->data_conclusao->diffInDays(now(), false);
    }
}
