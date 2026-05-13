<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Identificar cliente por CPF e retornar token Sanctum
     */
    public function identify(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'cpf' => 'required|string|size:11',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors(),
            ], 422);
        }

        $cpf = $request->input('cpf');
        $customer = Customer::findByCpf($cpf);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente não encontrado com o CPF informado',
            ], 404);
        }

        // Revogar tokens anteriores para este cliente (opcional)
        // $customer->tokens()->delete();

        // Criar novo token
        $token = $customer->createToken('auth-token');

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $token->plainTextToken,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'cpf' => $customer->cpf,
                    'phone' => $customer->phone,
                ],
            ],
            'message' => 'Identificação realizada com sucesso',
        ]);
    }
}
