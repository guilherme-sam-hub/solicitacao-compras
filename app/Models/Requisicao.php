<?php

namespace App\Models;

use App\States\Requisicao\StatusRequisicao;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\ModelStates\HasStates;
use Illuminate\Support\Str;


class Requisicao extends Model
{
    use HasFactory, HasStates;

    protected $table = 'requisicoes';

    protected $fillable = [
        'solicitante_nome', 'matricula', 'solicitante_email',
        'area', 'equipe', 'tipo', 'item_servico', 'quantidade',
        'referencia_link', 'arquivo_referencia',
    ];

    protected $casts = [
        'status' => StatusRequisicao::class,
        'aprovada_em' => 'datetime',
        'autorizada_em' => 'datetime',
        'finalizada_em' => 'datetime',
    ];

    public function orcamentos(): HasMany
    {
        return $this->hasMany(Orcamento::class);
    }

    public function compra(): HasOne
    {
        return $this->hasOne(Compra::class);
    }
    protected static function booted()
    {
        static::creating(function ($requisicao) {
            if (empty($requisicao->uuid)) {
                $requisicao->uuid = (string) Str::uuid();
            }
        });
    }
}
