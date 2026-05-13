<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Support\Collection;

class ChatService
{
    private ?Customer $customer = null;

    public function setCustomer(?Customer $customer): self
    {
        $this->customer = $customer;
        return $this;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    /**
     * Processar mensagem do usuário e retornar resposta baseada em intenções
     */
    public function processMessage(string $message): array
    {
        $message = strtolower(trim($message));
        $intention = $this->detectIntention($message);

        return match ($intention) {
            'saudacao' => $this->handleSaudacao(),
            'ajuda' => $this->handleAjuda(),
            'consultar_faturas' => $this->handleConsultarFaturas(),
            'detalhes_fatura' => $this->handleDetalhesFatura($message),
            'despedida' => $this->handleDespedida(),
            'cpf' => $this->handleCpfInput($message),
            default => $this->handleUnknown(),
        };
    }

    /**
     * Detectar intenção da mensagem
     */
    private function detectIntention(string $message): string
    {
        // Saudações
        if (preg_match('/^(oi|olá|ola|bom dia|boa tarde|boa noite|hello|hi|hey)/', $message)) {
            return 'saudacao';
        }

        // Ajuda
        if (preg_match('/(ajuda|help|opções|opcoes|menu|comandos|o que posso fazer)/', $message)) {
            return 'ajuda';
        }

        // Consultar faturas
        if (preg_match('/(fatura|faturas|boleto|boletos|conta|contas|cobrança|cobranca|pagar|dívida|divida)/', $message)) {
            if (preg_match('/(detalhe|detalhes|informação|informacoes|numero|número|#\d+)/', $message)) {
                return 'detalhes_fatura';
            }
            return 'consultar_faturas';
        }

        // Despedida
        if (preg_match('/(tchau|adeus|até logo|ate logo|bye|fim|encerrar|sair)/', $message)) {
            return 'despedida';
        }

        // CPF input (apenas números, 11 dígitos)
        if (preg_match('/^\d{11}$/', preg_replace('/\D/', '', $message))) {
            return 'cpf';
        }

        return 'unknown';
    }

    private function handleSaudacao(): array
    {
        if ($this->customer) {
            return [
                'message' => "Olá, {$this->customer->name}! Como posso ajudar você hoje?",
                'suggestions' => ['Ver minhas faturas', 'Ajuda'],
            ];
        }

        return [
            'message' => 'Olá! Bem-vindo ao Finance Chat. Para acessar suas informações, por favor, digite seu CPF (apenas números).',
            'suggestions' => ['12345678900'],
        ];
    }

    private function handleAjuda(): array
    {
        if (!$this->customer) {
            return [
                'message' => 'Primeiro, você precisa se identificar. Digite seu CPF (apenas números) para acessar suas informações.',
                'suggestions' => ['Digitar CPF'],
            ];
        }

        return [
            'message' => 'Posso ajudar você com:\n\n• Ver suas faturas\n• Detalhes de uma fatura específica\n• Informações sobre vencimentos\n\nO que você gostaria de fazer?',
            'suggestions' => ['Ver faturas', 'Última fatura'],
        ];
    }

    private function handleConsultarFaturas(): array
    {
        if (!$this->customer) {
            return [
                'message' => 'Por favor, digite seu CPF (apenas números) para acessar suas faturas.',
                'suggestions' => ['Digitar CPF'],
            ];
        }

        $invoices = $this->customer->invoices()
            ->orderBy('due_date', 'desc')
            ->limit(5)
            ->get();

        if ($invoices->isEmpty()) {
            return [
                'message' => 'Você não possui faturas cadastradas.',
                'suggestions' => ['Voltar ao menu'],
            ];
        }

        $summary = $this->formatInvoicesSummary($invoices);

        return [
            'message' => "Aqui estão suas últimas faturas:\n\n{$summary}",
            'data' => $invoices,
            'suggestions' => ['Ver detalhes', 'Faturas pendentes'],
        ];
    }

    private function handleDetalhesFatura(string $message): array
    {
        if (!$this->customer) {
            return [
                'message' => 'Por favor, digite seu CPF primeiro.',
                'suggestions' => ['Digitar CPF'],
            ];
        }

        // Extrair número da fatura da mensagem
        if (preg_match('/#?(\d+)/', $message, $matches)) {
            $invoiceId = (int) $matches[1];
            $invoice = $this->customer->invoices()->find($invoiceId);

            if ($invoice) {
                return [
                    'message' => $this->formatInvoiceDetails($invoice),
                    'data' => $invoice,
                    'suggestions' => ['Voltar', 'Ver outras faturas'],
                ];
            }
        }

        // Se não encontrou ID específico, mostrar últimas faturas
        return $this->handleConsultarFaturas();
    }

    private function handleDespedida(): array
    {
        return [
            'message' => 'Obrigado por usar o Finance Chat! Até logo e tenha um ótimo dia! 👋',
            'suggestions' => ['Nova consulta'],
        ];
    }

    private function handleCpfInput(string $message): array
    {
        $cpf = preg_replace('/\D/', '', $message);
        $customer = Customer::findByCpf($cpf);

        if (!$customer) {
            return [
                'message' => 'CPF não encontrado. Por favor, verifique e tente novamente.',
                'suggestions' => ['Tentar outro CPF', '12345678900'],
            ];
        }

        $this->setCustomer($customer);

        return [
            'message' => "Identificação realizada com sucesso! Bem-vindo, {$customer->name}. Como posso ajudar?",
            'customer' => $customer,
            'suggestions' => ['Ver faturas', 'Ajuda'],
        ];
    }

    private function handleUnknown(): array
    {
        if (!$this->customer) {
            return [
                'message' => 'Desculpe, não entendi. Para começar, digite seu CPF (apenas números) ou digite "ajuda" para ver as opções disponíveis.',
                'suggestions' => ['Digitar CPF', 'Ajuda'],
            ];
        }

        return [
            'message' => 'Desculpe, não entendi. Digite "ajuda" para ver as opções disponíveis.',
            'suggestions' => ['Ver faturas', 'Ajuda'],
        ];
    }

    private function formatInvoicesSummary(Collection $invoices): string
    {
        $lines = [];
        foreach ($invoices as $invoice) {
            $statusLabel = match($invoice->status) {
                'paid' => '✅ Pago',
                'pending' => '⏳ Pendente',
                'overdue' => '⚠️ Atrasado',
                'canceled' => '❌ Cancelado',
                default => ucfirst($invoice->status),
            };

            $lines[] = "📄 #{$invoice->id} - Ref: {$invoice->reference_month}\n"
                . "   Valor: R$ " . number_format($invoice->amount, 2, ',', '.')
                . " | Vencimento: " . date('d/m/Y', strtotime($invoice->due_date))
                . "\n   Status: {$statusLabel}";
        }

        return implode("\n\n", $lines);
    }

    private function formatInvoiceDetails(Invoice $invoice): string
    {
        $statusLabel = match($invoice->status) {
            'paid' => '✅ Pago',
            'pending' => '⏳ Pendente',
            'overdue' => '⚠️ Atrasado',
            'canceled' => '❌ Cancelado',
            default => ucfirst($invoice->status),
        };

        return "📄 *Detalhes da Fatura #{$invoice->id}*\n\n"
            . "Mês de Referência: {$invoice->reference_month}\n"
            . "Valor: R$ " . number_format($invoice->amount, 2, ',', '.') . "\n"
            . "Vencimento: " . date('d/m/Y', strtotime($invoice->due_date)) . "\n"
            . "Status: {$statusLabel}\n"
            . ($invoice->description ? "Descrição: {$invoice->description}" : '');
    }
}
