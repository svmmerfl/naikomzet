<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@naikomzet.com'],
            [
                'name' => 'Firman (Pemilik Toko)',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $kasir = User::updateOrCreate(
            ['email' => 'kasir@naikomzet.com'],
            [
                'name' => 'Sari (Petugas Kasir)',
                'password' => Hash::make('password'),
                'role' => 'kasir',
            ]
        );

        $this->call(ProductCatalogSeeder::class);

        $legacyMap = [
            'BMB-001' => 'SMB-061',
            'BMB-002' => 'SMB-026',
            'MKN-001' => 'SMB-041',
            'MKN-002' => 'SMB-042',
            'MNM-001' => 'SMB-081',
            'MNM-002' => 'SMB-086',
            'KBR-001' => 'SMB-132',
        ];

        foreach ($legacyMap as $legacySku => $targetSku) {
            $legacy = Product::where('sku', $legacySku)->first();
            $target = Product::where('sku', $targetSku)->first();
            if ($legacy && $target) {
                $legacy->transactionItems()->update(['product_id' => $target->id]);
                $legacy->stockMovements()->update(['product_id' => $target->id]);
                $legacy->purchaseItems()->update(['product_id' => $target->id]);
                $legacy->delete();
            }
        }

        Category::whereIn('slug', ['sembako-utama', 'makanan-instan', 'minuman-kopi', 'kebersihan'])
            ->doesntHave('products')
            ->delete();

        $sampleProducts = Product::whereIn('sku', ['SMB-001', 'SMB-012', 'SMB-041'])
            ->orderBy('sku')
            ->get()
            ->values();

        // Seed sample transactions over the last 7 days if none exist
        if (Transaction::count() === 0 && $sampleProducts->count() >= 3) {
            $sampleDays = [6, 5, 4, 3, 2, 1, 0];
            $counter = 1;

            foreach ($sampleDays as $daysAgo) {
                $date = Carbon::now()->subDays($daysAgo)->setTime(10 + ($daysAgo % 6), 15);
                $selected = [
                    ['product' => $sampleProducts[0], 'qty' => 1 + ($daysAgo % 2)],
                    ['product' => $sampleProducts[1], 'qty' => 2],
                    ['product' => $sampleProducts[2], 'qty' => 5],
                ];

                $total = 0;
                foreach ($selected as $line) {
                    $total += $line['product']->selling_price * $line['qty'];
                }

                $paymentMethod = $daysAgo % 3 === 0 ? 'qris' : 'tunai';
                $paidAmount = $paymentMethod === 'qris' ? $total : (int) (ceil($total / 50000) * 50000);

                $tx = new Transaction([
                    'invoice_number' => 'TRX-'.$date->format('Ymd').'-'.str_pad((string) $counter++, 4, '0', STR_PAD_LEFT),
                    'user_id' => $daysAgo % 2 === 0 ? $kasir->id : $admin->id,
                    'customer_name' => $daysAgo % 2 === 0 ? 'Pelanggan Umum' : 'Ibu Rina',
                    'payment_method' => $paymentMethod,
                    'total_amount' => $total,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $paidAmount - $total,
                ]);
                $tx->created_at = $date;
                $tx->updated_at = $date;
                $tx->save();

                foreach ($selected as $line) {
                    $p = $line['product'];
                    $txItem = new TransactionItem([
                        'transaction_id' => $tx->id,
                        'product_id' => $p->id,
                        'quantity' => $line['qty'],
                        'unit_price' => $p->selling_price,
                        'cost_price' => $p->cost_price,
                        'subtotal' => $p->selling_price * $line['qty'],
                    ]);
                    $txItem->created_at = $date;
                    $txItem->updated_at = $date;
                    $txItem->save();
                }
            }
        }
    }
}
