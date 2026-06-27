<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BudgetItemSeeder extends Seeder
{
    public function run(): void
    {
        $budgetId   = DB::table('budgets')->where('name', 'Anggaran Operasional 2026')->value('id');
        $itBudgetId = DB::table('budgets')->where('name', 'Anggaran IT 2026')->value('id');
        $atkAccountId  = DB::table('accounts')->where('code', '502')->value('id');
        $opAccountId   = DB::table('accounts')->where('code', '501')->value('id');

        if ($budgetId) {
            $items = [
                ['budget_id' => $budgetId, 'account_id' => $opAccountId,  'amount' => 60000000, 'description' => 'Biaya Operasional Bulanan'],
                ['budget_id' => $budgetId, 'account_id' => $atkAccountId,  'amount' => 12000000, 'description' => 'Pembelian ATK Tahunan'],
            ];
            foreach ($items as $item) {
                DB::table('budget_items')->insert(array_merge($item, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        if ($itBudgetId) {
            DB::table('budget_items')->insert([
                'budget_id'   => $itBudgetId,
                'account_id'  => $opAccountId,
                'amount'      => 30000000,
                'description' => 'Pembelian Laptop',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
