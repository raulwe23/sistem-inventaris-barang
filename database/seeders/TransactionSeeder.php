<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $transactions = [
            ['code' => 'ATK-001', 'type' => 'in',  'quantity' => 100, 'note' => 'Pembelian rutin bulanan', 'date' => '-58 days'],
            ['code' => 'ATK-001', 'type' => 'out', 'quantity' => 30,  'note' => 'Distribusi ke divisi Marketing', 'date' => '-50 days'],
            ['code' => 'ATK-003', 'type' => 'in',  'quantity' => 20,  'note' => 'Restock spidol whiteboard', 'date' => '-45 days'],
            ['code' => 'ATK-003', 'type' => 'out', 'quantity' => 16,  'note' => 'Pemakaian ruang meeting', 'date' => '-30 days'],
            ['code' => 'ATK-005', 'type' => 'in',  'quantity' => 50,  'note' => 'Pembelian kertas HVS dari supplier ABC', 'date' => '-40 days'],
            ['code' => 'ATK-005', 'type' => 'out', 'quantity' => 5,   'note' => 'Kebutuhan cetak laporan bulanan', 'date' => '-20 days'],
            ['code' => 'ELK-001', 'type' => 'in',  'quantity' => 5,   'note' => 'Pengadaan laptop karyawan baru', 'date' => '-35 days'],
            ['code' => 'ELK-002', 'type' => 'out', 'quantity' => 1,   'note' => 'Dipindahkan ke ruang HRD', 'date' => '-25 days'],
            ['code' => 'KBR-003', 'type' => 'in',  'quantity' => 24,  'note' => 'Stok cairan pembersih lantai 1 dus', 'date' => '-33 days'],
            ['code' => 'KBR-003', 'type' => 'out', 'quantity' => 4,   'note' => 'Pemakaian cleaning service mingguan', 'date' => '-10 days'],
            ['code' => 'FRN-001', 'type' => 'in',  'quantity' => 10,  'note' => 'Pengadaan kursi untuk ruang baru', 'date' => '-28 days'],
            ['code' => 'CTK-001', 'type' => 'in',  'quantity' => 3,   'note' => 'Restock toner printer HP', 'date' => '-15 days'],
            ['code' => 'CTK-001', 'type' => 'out', 'quantity' => 1,   'note' => 'Penggantian toner printer lantai 2', 'date' => '-8 days'],
            ['code' => 'CTK-002', 'type' => 'in',  'quantity' => 12,  'note' => 'Pembelian tinta printer Epson', 'date' => '-12 days'],
            ['code' => 'ATK-006', 'type' => 'out', 'quantity' => 3,   'note' => 'Distribusi ke divisi Keuangan', 'date' => '-5 days'],
        ];

        foreach ($transactions as $trx) {
            $item = Item::where('code', $trx['code'])->first();

            if (! $item) {
                continue;
            }

            Transaction::create([
                'item_id' => $item->id,
                'type' => $trx['type'],
                'quantity' => $trx['quantity'],
                'note' => $trx['note'],
                'transaction_date' => Carbon::parse($trx['date']),
            ]);
        }
    }
}
