<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TokenController extends Controller
{
    public function store(LoginRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $dados['email'] = Str::lower($dados['email']);

        /** @var UserProvider $provider */
        $provider = Auth::guard('web')->getProvider();
        /** @var User|null $usuario */
        $usuario = $provider->retrieveByCredentials($dados);

        if ($usuario === null || ! $provider->validateCredentials($usuario, $dados)) {
            return response()->json(['message' => 'E-mail ou senha incorretos.'], 401);
        }

        $expiraEm = now()->addHours(8);
        $token = $usuario->createToken('api-patinhas-felizes', ['*'], $expiraEm);

        return response()->json([
            'token_type' => 'Bearer',
            'token' => $token->plainTextToken,
            'expira_em' => $expiraEm->toIso8601String(),
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Token revogado com sucesso.']);
    }
}
