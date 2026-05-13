<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
    public function __construct(
        private ChatService $chatService
    ) {}

    /**
     * Processar mensagem do chat e retornar resposta
     */
    public function message(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Se o usuário estiver autenticado, definir o cliente no serviço
        if ($request->user()) {
            $this->chatService->setCustomer($request->user());
        }

        $response = $this->chatService->processMessage($request->input('message'));

        // Se o chat retornou um cliente (identificação por CPF), atualizar a sessão
        if (isset($response['customer']) && $response['customer']) {
            // O token já está vinculado ao cliente via Sanctum
            // Aqui podemos apenas informar que a identificação foi bem sucedida
        }

        return response()->json([
            'success' => true,
            'data' => [
                'response' => $response['message'],
                'suggestions' => $response['suggestions'] ?? [],
                'metadata' => array_diff_key($response, ['message' => '', 'suggestions' => '']),
            ],
        ]);
    }
}
