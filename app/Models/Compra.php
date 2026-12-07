<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Compra extends Model
{
    protected $fillable = [
        'requisicao_id',
        'arquivo_requisicao_despesa',
        'arquivo_nota_fiscal',
    ];
    public function requisicao(): BelongsTo
    {
        return $this->belongsTo(Requisicao::class);
    }

}
