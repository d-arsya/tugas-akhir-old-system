<?php

namespace Database\Seeders;

use App\Models\Ewallet;
use App\Models\EwalletTransaction;
use App\Models\EwalletTransactionDetail;
use App\Models\EwalletTransactionItem;
use Illuminate\Database\Seeder;

class EwalletTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ewallets = Ewallet::all();
        if ($ewallets->isEmpty()) {
            return;
        }

        $canteenItems = [
            ['desc' => 'Nasi Soto Ayam + Es Teh Manis', 'price' => 15000],
            ['desc' => 'Air Mineral Botol Santri', 'price' => 5000],
            ['desc' => 'Buku Tulis Santri & Pulpen', 'price' => 12000],
            ['desc' => 'Kitab Matan Al-Ajurumiyyah', 'price' => 35000],
            ['desc' => 'Snack Roti & Susu UHT', 'price' => 10000],
            ['desc' => 'Sabun Mandi & Pasta Gigi', 'price' => 18000],
        ];

        $txCounter = 1;

        foreach ($ewallets as $ewallet) {
            // 1. Income: Top-up saldo via transfer Bank BSI
            $txIncome = EwalletTransaction::create([
                'ewallet_id'           => $ewallet->id,
                'code'                 => '01202607' . sprintf('%04d', $txCounter++),
                'name'                 => 'Isi saldo',
                'type'                 => 'income',
                'amount'               => 300000,
                'status'               => 'valid',
                'payment_method'       => 'Bank Transfer (Manual)',
                'payment_date'         => '2026-07-05 08:30:00',
                'payment_attachment'   => null,
                'payment_amount'       => 300000,
                'payment_account'      => 'BSI 9898 6652 2522 888',
                'payment_on_behalf_of' => 'Tabungan Pondok ROJA',
                'payment_note'         => 'Uang saku santri via transfer wali',
                'invalid_note'         => null,
                'transfer_news_number' => rand(10, 99),
                'created_at'           => '2026-07-05 08:30:00',
                'updated_at'           => '2026-07-05 08:35:00',
            ]);

            EwalletTransactionDetail::create([
                'ewallet_id'             => $ewallet->id,
                'ewallet_transaction_id' => $txIncome->id,
                'created_at'             => '2026-07-05 08:30:00',
                'updated_at'             => '2026-07-05 08:30:00',
            ]);

            // 2. Purchase: Jajan di Toko / Koperasi Pondok Roja
            $randomItem = $canteenItems[array_rand($canteenItems)];
            $txPurchase = EwalletTransaction::create([
                'ewallet_id'           => $ewallet->id,
                'code'                 => '03202607' . sprintf('%04d', $txCounter++),
                'name'                 => 'Purchase',
                'type'                 => 'purchase',
                'amount'               => $randomItem['price'],
                'status'               => 'valid',
                'payment_method'       => 'E-Wallet',
                'payment_date'         => null,
                'payment_attachment'   => null,
                'payment_amount'       => null,
                'payment_account'      => '2026001',
                'payment_on_behalf_of' => 'Toko Pondok Roja',
                'payment_note'         => null,
                'invalid_note'         => null,
                'transfer_news_number' => null,
                'created_at'           => '2026-07-12 12:15:00',
                'updated_at'           => '2026-07-12 12:15:00',
            ]);

            EwalletTransactionDetail::create([
                'ewallet_id'             => $ewallet->id,
                'ewallet_transaction_id' => $txPurchase->id,
                'created_at'             => '2026-07-12 12:15:00',
                'updated_at'             => '2026-07-12 12:15:00',
            ]);

            EwalletTransactionItem::create([
                'ewallet_transaction_id' => $txPurchase->id,
                'description'            => $randomItem['desc'],
                'price'                  => $randomItem['price'],
                'created_at'             => '2026-07-12 12:15:00',
                'updated_at'             => '2026-07-12 12:15:00',
            ]);

            // 3. Expense: Tarik Saldo Tunai di Kasir Keuangan
            $txExpense = EwalletTransaction::create([
                'ewallet_id'           => $ewallet->id,
                'code'                 => '02202607' . sprintf('%04d', $txCounter++),
                'name'                 => 'Tarik saldo',
                'type'                 => 'expense',
                'amount'               => 50000,
                'status'               => 'valid',
                'payment_method'       => 'Cash',
                'payment_date'         => null,
                'payment_attachment'   => null,
                'payment_amount'       => null,
                'payment_account'      => 'Cash',
                'payment_on_behalf_of' => 'Keuangan TMQ Roja',
                'payment_note'         => 'Tarik tunai uang saku kegiatan',
                'invalid_note'         => null,
                'transfer_news_number' => null,
                'created_at'           => '2026-07-20 16:45:00',
                'updated_at'           => '2026-07-20 16:45:00',
            ]);

            EwalletTransactionDetail::create([
                'ewallet_id'             => $ewallet->id,
                'ewallet_transaction_id' => $txExpense->id,
                'created_at'             => '2026-07-20 16:45:00',
                'updated_at'             => '2026-07-20 16:45:00',
            ]);
        }
    }
}
