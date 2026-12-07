<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerificarPapel
{
    /**
     * Uso: ->middleware('papel:adm')
     * Vários papéis: ->middleware('papel:aprovador,adm')
     */
    public function handle(Request $request, Closure $next, string ...$papeis)
    {
        $papel = $request->user()?->papel;

        if (! $papel || ! in_array($papel, $papeis, true)) {
            abort(403, 'Seu papel não permite executar esta ação.');
        }

        return $next($request);
    }
}

