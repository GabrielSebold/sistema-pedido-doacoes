<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Necessidade extends Model
{
    protected $table = 'necessidades';

    protected $fillable = [
        'usuario_id',
        'categoria_id',
        'titulo',
        'descricao',
        'quantidade_necessaria',
        'quantidade_recebida',
        'status',
        'prazo',
        'endereco_entrega',
    ];

    protected function casts(): array
    {
        return [
            'prazo' => 'date',
        ];
    }

    public function ong()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function doacoes()
    {
        return $this->hasMany(Doacao::class, 'necessidade_id');
    }

    public function quantidadeRestante(): int
    {
        return max(0, $this->quantidade_necessaria - $this->quantidade_recebida);
    }

    public function percentualProgresso(): int
    {
        if ($this->quantidade_necessaria === 0) {
            return 100;
        }

        return min(100, (int) round(($this->quantidade_recebida / $this->quantidade_necessaria) * 100));
    }

    public function estaAtendida(): bool
    {
        return $this->quantidade_recebida >= $this->quantidade_necessaria;
    }

    public function statusCalculado(): string
    {
        return $this->estaAtendida() ? 'atendida' : 'pendente';
    }

    public function atualizarStatus(): void
    {
        $this->status = $this->statusCalculado();
        $this->save();
    }

    public function scopePendentes(Builder $query): Builder
    {
        return $query->whereColumn('quantidade_recebida', '<', 'quantidade_necessaria');
    }

    public function scopeAtendidas(Builder $query): Builder
    {
        return $query->whereColumn('quantidade_recebida', '>=', 'quantidade_necessaria');
    }
}
