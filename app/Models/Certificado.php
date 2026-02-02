<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Certificado extends Model
{
    use SoftDeletes;

    protected $table = 'certificados';

    protected $fillable = [
        'matricula_id',
        'codigo',
        'data_emissao',
        'data_vencimento',
        'status',
    ];

    protected $casts = [
        'data_emissao' => 'datetime',
        'data_vencimento' => 'datetime',
    ];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }

    /**
     * Scope: Certificados válidos
     */
    public function scopeValido(Builder $query): Builder
    {
        return $query->where('status', 'valido');
    }

    /**
     * Scope: Certificados vencendo em até N dias
     */
    public function scopeVencendo(Builder $query, int $dias = 30): Builder
    {
        return $query->where('status', 'vencendo')
                     ->where('data_vencimento', '>', now())
                     ->where('data_vencimento', '<=', now()->addDays($dias));
    }

    /**
     * Scope: Certificados vencidos
     */
    public function scopeVencido(Builder $query): Builder
    {
        return $query->where('status', 'vencido')
                     ->where('data_vencimento', '<', now());
    }

    /**
     * Mutador: Atualiza status baseado na data de vencimento
     */
    public function updateStatus(): self
    {
        $diasParaVencer = $this->data_vencimento->diffInDays(now(), false);
        
        if ($diasParaVencer < 0) {
            $this->status = 'vencido';
        } elseif ($diasParaVencer <= 30) {
            $this->status = 'vencendo';
        } else {
            $this->status = 'valido';
        }
        
        return $this;
    }

    /**
     * Método: Calcula dias até vencer
     */
    public function diasParaVencer(): int
    {
        return $this->data_vencimento->diffInDays(now(), false);
    }

    /**
     * Método: Verifica se está válido
     */
    public function estaValido(): bool
    {
        return $this->status === 'valido' && $this->data_vencimento > now();
    }

    /**
     * Método: Gera link de download do certificado (padrão UUID no código)
     */
    public function getDownloadUrl(): string
    {
        return route('certificados.download', $this->codigo);
    }
}
