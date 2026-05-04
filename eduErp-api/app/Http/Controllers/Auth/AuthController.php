<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * @unauthenticated
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:4'],
            'email' => ['required', 'email:rfc,dns'],
            'password' => ['required', 'string', 'min:6'],
        ]);
        if (User::query()->firstWhere('users.email', $validated['email'])) {
            return response()->json([
                'message' => 'Requisição Inválida',
            ], 400);
        }
        User::query()
            ->create($validated);

        return response()->json([
            'message' => 'Usuário Cadastrado com Sucesso!',
        ], 201);
    }

    /**
     * @unauthenticated
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc,dns'],
            'password' => ['required', 'string', 'min:6'],
        ]);
        if (!$token = Auth::attempt($validated)) {
            return response()->json(['message' => 'Credenciais Inválidas ou Incorretas'], 401);
        }

        return response()->json([
            'message' => 'Usuário Logado com Sucesso!',
            'token' => $token,
        ]);
    }

    public function logout(): Response
    {
        Auth::logout();

        return response()->noContent();
    }
}
