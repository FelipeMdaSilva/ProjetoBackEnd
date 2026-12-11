<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidarJson
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isJson() && $request->getContent() !== '' && ! json_validate($request->getContent())) {
            return response()->json(['message' => 'O corpo da requisição contém JSON inválido.'], 400);
        }

        return $next($request);
    }
}
