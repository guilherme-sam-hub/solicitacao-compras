<?php

namespace App\States\Requisicao;

use Spatie\ModelStates\State;
use Spatie\ModelStates\StateConfig;

abstract class StatusRequisicao extends State
{
    public static function config(): StateConfig
    {
        return parent::config()
            ->default(PendenteAprovacao::class)
            ->allowTransition(PendenteAprovacao::class, EmCotacao::class)
            ->allowTransition(PendenteAprovacao::class, Rejeitada::class)
            ->allowTransition(EmCotacao::class, AguardandoAutorizacao::class)
            ->allowTransition(AguardandoAutorizacao::class, EmCompra::class)
            ->allowTransition(EmCompra::class, Finalizada::class);
    }

    // Rótulo e cor alimentam os badges das telas
    abstract public function rotulo(): string;

    abstract public function cor(): string;
}
