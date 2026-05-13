<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cliente fixo para testes - CPF: 12345678900
        $customer = Customer::create([
            'name' => 'João da Silva',
            'email' => 'joao.silva@email.com',
            'cpf' => '12345678900',
            'phone' => '(11) 99999-9999',
        ]);

        // Criar faturas para o cliente
        $invoices = [
            [
                'reference_month' => '2024-01',
                'due_date' => '2024-01-10',
                'amount' => 150.00,
                'status' => 'paid',
                'description' => 'Fatura de Janeiro/2024',
            ],
            [
                'reference_month' => '2024-02',
                'due_date' => '2024-02-10',
                'amount' => 200.50,
                'status' => 'paid',
                'description' => 'Fatura de Fevereiro/2024',
            ],
            [
                'reference_month' => '2024-03',
                'due_date' => '2024-03-10',
                'amount' => 175.25,
                'status' => 'pending',
                'description' => 'Fatura de Março/2024',
            ],
            [
                'reference_month' => '2024-04',
                'due_date' => '2024-04-10',
                'amount' => 320.00,
                'status' => 'pending',
                'description' => 'Fatura de Abril/2024',
            ],
            [
                'reference_month' => '2024-05',
                'due_date' => '2024-05-10',
                'amount' => 189.90,
                'status' => 'overdue',
                'description' => 'Fatura de Maio/2024 - Vencida',
            ],
        ];

        foreach ($invoices as $invoiceData) {
            Invoice::create([
                'customer_id' => $customer->id,
                ...$invoiceData,
            ]);
        }

        // Criar mais um cliente para testes
        $customer2 = Customer::create([
            'name' => 'Maria Santos',
            'email' => 'maria.santos@email.com',
            'cpf' => '98765432100',
            'phone' => '(21) 98888-8888',
        ]);

        Invoice::create([
            'customer_id' => $customer2->id,
            'reference_month' => '2024-03',
            'due_date' => '2024-03-15',
            'amount' => 450.00,
            'status' => 'paid',
            'description' => 'Fatura de Março/2024',
        ]);
    }
}
