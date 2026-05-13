<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Listar faturas do cliente autenticado
     */
    public function invoices(Request $request): JsonResponse
    {
        $customer = $request->user();

        $invoices = $customer->invoices()
            ->orderBy('due_date', 'desc')
            ->get()
            ->map(function ($invoice) {
                return [
                    'id' => $invoice->id,
                    'reference_month' => $invoice->reference_month,
                    'due_date' => $invoice->due_date->format('Y-m-d'),
                    'due_date_formatted' => $invoice->due_date->format('d/m/Y'),
                    'amount' => (float) $invoice->amount,
                    'formatted_amount' => 'R$ ' . number_format($invoice->amount, 2, ',', '.'),
                    'status' => $invoice->status,
                    'status_label' => $invoice->status_label,
                    'description' => $invoice->description,
                ];
            });

        // Resumo das faturas
        $summary = [
            'total' => $invoices->count(),
            'paid' => $invoices->where('status', 'paid')->count(),
            'pending' => $invoices->where('status', 'pending')->count(),
            'overdue' => $invoices->where('status', 'overdue')->count(),
            'total_amount' => $invoices->sum('amount'),
            'pending_amount' => $invoices->whereIn('status', ['pending', 'overdue'])->sum('amount'),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'invoices' => $invoices,
                'summary' => $summary,
            ],
            'message' => 'Faturas recuperadas com sucesso',
        ]);
    }

    /**
     * Obter detalhes de uma fatura específica
     */
    public function invoiceDetail(Request $request, int $id): JsonResponse
    {
        $customer = $request->user();

        $invoice = $customer->invoices()->find($id);

        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'Fatura não encontrada',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $invoice->id,
                'reference_month' => $invoice->reference_month,
                'due_date' => $invoice->due_date->format('Y-m-d'),
                'due_date_formatted' => $invoice->due_date->format('d/m/Y'),
                'amount' => (float) $invoice->amount,
                'formatted_amount' => 'R$ ' . number_format($invoice->amount, 2, ',', '.'),
                'status' => $invoice->status,
                'status_label' => $invoice->status_label,
                'description' => $invoice->description,
                'created_at' => $invoice->created_at->format('Y-m-d H:i:s'),
            ],
            'message' => 'Fatura recuperada com sucesso',
        ]);
    }
}
