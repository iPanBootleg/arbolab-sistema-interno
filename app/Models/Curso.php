<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Curso extends Model
{
    use SoftDeletes;

    protected $table = 'cursos';

    protected $fillable = [
        'nome',
        'descricao',
        'thumbnail_path',
        'validade_certificado_meses',
        'norma',
    ];

    public function turmas()
    {
        return $this->hasMany(Turma::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    /**
     * Scope: Ordenar por nome alfabeticamente
     */
    public function scopeOrdenadosPorNome(Builder $query): Builder
    {
        return $query->orderBy('nome', 'asc');
    }

    /**
     * Scope: Filtrar por norma
     */
    public function scopePorNorma(Builder $query, string $norma): Builder
    {
        return $query->where('norma', $norma);
    }

    /**
     * Scope: Com contagem de turmas ativas
     */
    public function scopeComTurmasAtivas(Builder $query): Builder
    {
        return $query->withCount(['turmas' => fn($q) => $q->where('status', 'aberta')]);
    }

    /**
     * Scope: Com contagem de matrículas ativas
     */
    public function scopeComMatriculasAtivas(Builder $query): Builder
    {
        return $query->withCount(['matriculas' => fn($q) => $q->where('situacao_matricula', 'regular')]);
    }

    /**
     * Método: Calcula thumbnail com fallback para placeholder
     */
    public function getThumbnail(): string
    {
        if ($this->thumbnail_path && file_exists(public_path($this->thumbnail_path))) {
            return asset($this->thumbnail_path);
        }
        return asset('images/placeholder-curso.png');
    }

    /**
     * Método: Conta turmas ativas (status = aberta)
     */
    public function contarTurmasAtivas(): int
    {
        return $this->turmas()->where('status', 'aberta')->count();
    }

    /**
     * Método: Obtém turma mais recente
     */
    public function turmaRecente()
    {
        return $this->turmas()->latest('data_inicio')->first();
    }

    /**
     * Método: Conta alunos matriculados (ativos)
     */
    public function contarAlunosAtivos(): int
    {
        return $this->matriculas()->where('situacao_matricula', 'regular')->count();
    }

    /**
     * Método: Calcula data de vencimento do certificado baseado na válidade
     */
    public function calcularDataVencimentoCertificado(): \Carbon\Carbon
    {
        return now()->addMonths($this->validade_certificado_meses);
    }

    /**
     * Método: Normalizador de thumbnail path
     */
    public static function getNormaThumbnail(string $norma): string
    {
        $thumbnails = [
            'NR 12' => 'images/nr12.png',
            'NR 33' => 'images/nr33.png',
            'NR 35' => 'images/nr35.png',
            'NR 10' => 'images/nr10.png',
        ];
        return $thumbnails[$norma] ?? 'images/placeholder-curso.png';
    }
}
