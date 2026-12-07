<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Orcamento extends Model
{
    protected $fillable = ['requisicao_id', 'fornecedor', 'valor', 'arquivo'];

    protected $casts = ['valor' => 'decimal:2'];

    public function requisicao(): BelongsTo
    {
        return $this->belongsTo(Requisicao::class);
    }

}
