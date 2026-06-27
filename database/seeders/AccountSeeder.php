<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // Asset
            ['code' => '101', 'name' => 'Kas Utama',              'type' => 'asset'],
            ['code' => '102', 'name' => 'Kas Kecil',              'type' => 'asset'],
            ['code' => '103', 'name' => 'Bank BCA',               'type' => 'asset'],
            ['code' => '104', 'name' => 'Bank Mandiri',           'type' => 'asset'],
            ['code' => '111', 'name' => 'Piutang Anggota',        'type' => 'asset'],
            ['code' => '121', 'name' => 'Perlengkapan Kantor',    'type' => 'asset'],
            ['code' => '131', 'name' => 'Aset Tetap',             'type' => 'asset'],
            ['code' => '132', 'name' => 'Akumulasi Depresiasi',   'type' => 'asset'],

            // Liability
            ['code' => '201', 'name' => 'Hutang Usaha',           'type' => 'liability'],
            ['code' => '202', 'name' => 'Hutang Jangka Pendek',   'type' => 'liability'],

            // Equity
            ['code' => '301', 'name' => 'Modal Awal',             'type' => 'equity'],
            ['code' => '302', 'name' => 'Dana Cadangan',          'type' => 'equity'],
            ['code' => '303', 'name' => 'Saldo Laba',             'type' => 'equity'],

            // Revenue
            ['code' => '401', 'name' => 'Pendapatan Iuran',       'type' => 'revenue'],
            ['code' => '402', 'name' => 'Pendapatan Donasi',      'type' => 'revenue'],
            ['code' => '403', 'name' => 'Pendapatan Lain-lain',   'type' => 'revenue'],

            // Expense
            ['code' => '501', 'name' => 'Biaya Operasional',      'type' => 'expense'],
            ['code' => '502', 'name' => 'Biaya ATK',              'type' => 'expense'],
            ['code' => '503', 'name' => 'Biaya Perawatan',        'type' => 'expense'],
            ['code' => '504', 'name' => 'Biaya Depresiasi Aset',  'type' => 'expense'],
            ['code' => '505', 'name' => 'Biaya Event',            'type' => 'expense'],
            ['code' => '506', 'name' => 'Biaya Administrasi',     'type' => 'expense'],
        ];

        foreach ($accounts as $account) {
            DB::table('accounts')->updateOrInsert(['code' => $account['code']], array_merge($account, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
