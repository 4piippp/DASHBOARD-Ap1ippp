<?php

namespace Database\Seeders;

use App\Models\MonthlyTarget;
use App\Models\Product;
use App\Models\ProtectionSale;
use App\Models\Sale;
use App\Models\SalesPerson;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ap1ippp.com'],
            [
                'name' => 'Ap1ippp Executive',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@ap1ippp.com'],
            [
                'name' => 'Store Director',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Retail Bahan Bangunan & Home Improvement (Merek Terkenal)
        $productsData = [
            // Flooring
            ['sku' => 'FLR-RMN-01', 'name' => 'RomanGranit dQuarry 60x60 (Box)', 'category' => 'Flooring', 'unit_price' => 420000, 'cost_price' => 285000, 'stock' => 640, 'status' => 'active'],
            ['sku' => 'FLR-NRO-02', 'name' => 'Niro Granite Polished 80x80 (Box)', 'category' => 'Flooring', 'unit_price' => 680000, 'cost_price' => 460000, 'stock' => 420, 'status' => 'active'],
            ['sku' => 'FLR-TCO-03', 'name' => 'Taco Luxury Vinyl Plank 3mm (Box)', 'category' => 'Flooring', 'unit_price' => 540000, 'cost_price' => 360000, 'stock' => 510, 'status' => 'active'],

            // Plumbing
            ['sku' => 'PLB-RCK-01', 'name' => 'Rucika PVC AW 4 Inch (Batang)', 'category' => 'Plumbing', 'unit_price' => 195000, 'cost_price' => 130000, 'stock' => 980, 'status' => 'active'],
            ['sku' => 'PLB-WVN-02', 'name' => 'Wavin Tigris PPR Green 32mm (Set)', 'category' => 'Plumbing', 'unit_price' => 310000, 'cost_price' => 205000, 'stock' => 540, 'status' => 'active'],
            ['sku' => 'PLB-GRD-03', 'name' => 'Grundfos Scala2 Booster Pump', 'category' => 'Plumbing', 'unit_price' => 6850000, 'cost_price' => 4950000, 'stock' => 85, 'status' => 'active'],

            // Bathroom
            ['sku' => 'BTH-TOT-01', 'name' => 'TOTO CW421J Dual Flush Closet', 'category' => 'Bathroom', 'unit_price' => 3850000, 'cost_price' => 2680000, 'stock' => 140, 'status' => 'active'],
            ['sku' => 'BTH-AMS-02', 'name' => 'American Standard Acacia E-Bidet', 'category' => 'Bathroom', 'unit_price' => 4450000, 'cost_price' => 3100000, 'stock' => 110, 'status' => 'active'],
            ['sku' => 'BTH-GRH-03', 'name' => 'Grohe Tempesta Rain Shower Set', 'category' => 'Bathroom', 'unit_price' => 5200000, 'cost_price' => 3650000, 'stock' => 95, 'status' => 'active'],

            // Doorway
            ['sku' => 'DRW-DKS-01', 'name' => 'Dekkson Smart Lock F99 Pro', 'category' => 'Doorway', 'unit_price' => 2950000, 'cost_price' => 1980000, 'stock' => 160, 'status' => 'active'],
            ['sku' => 'DRW-YLE-02', 'name' => 'Yale YDM7116A Digital Mortise', 'category' => 'Doorway', 'unit_price' => 5650000, 'cost_price' => 3950000, 'stock' => 75, 'status' => 'active'],
            ['sku' => 'DRW-PLM-03', 'name' => 'Paloma Architectural Lever Handle', 'category' => 'Doorway', 'unit_price' => 780000, 'cost_price' => 510000, 'stock' => 340, 'status' => 'active'],

            // Kitchen
            ['sku' => 'KTC-MDN-01', 'name' => 'Modena BH 1725 Built-in Gas Hob', 'category' => 'Kitchen', 'unit_price' => 4250000, 'cost_price' => 2980000, 'stock' => 125, 'status' => 'active'],
            ['sku' => 'KTC-BLC-02', 'name' => 'Blanco Silgranit Kitchen Sink', 'category' => 'Kitchen', 'unit_price' => 6400000, 'cost_price' => 4500000, 'stock' => 68, 'status' => 'active'],
            ['sku' => 'KTC-TKA-03', 'name' => 'Teka Slimline Cooker Hood 90cm', 'category' => 'Kitchen', 'unit_price' => 3650000, 'cost_price' => 2520000, 'stock' => 90, 'status' => 'active'],

            // Hardware & Sanitary
            ['sku' => 'HWS-WSR-01', 'name' => 'Wasser TLX-080 Basin Mixer', 'category' => 'Hardware & Sanitary', 'unit_price' => 1150000, 'cost_price' => 760000, 'stock' => 260, 'status' => 'active'],
            ['sku' => 'HWS-OND-02', 'name' => 'Onda Brass Gate Valve & Kran', 'category' => 'Hardware & Sanitary', 'unit_price' => 485000, 'cost_price' => 310000, 'stock' => 520, 'status' => 'active'],
            ['sku' => 'HWS-BSH-03', 'name' => 'Bosch GSB 185-LI Cordless Drill', 'category' => 'Hardware & Sanitary', 'unit_price' => 2450000, 'cost_price' => 1690000, 'stock' => 145, 'status' => 'active'],

            // Appliances
            ['sku' => 'APP-DKN-01', 'name' => 'Daikin Inverter Flash 1.5 PK', 'category' => 'Appliances', 'unit_price' => 7450000, 'cost_price' => 5550000, 'stock' => 115, 'status' => 'active'],
            ['sku' => 'APP-ELX-02', 'name' => 'Electrolux Front Load Washer 9kg', 'category' => 'Appliances', 'unit_price' => 6950000, 'cost_price' => 5100000, 'stock' => 88, 'status' => 'active'],
            ['sku' => 'APP-LG-03', 'name' => 'LG InstaView Side-by-Side 617L', 'category' => 'Appliances', 'unit_price' => 18900000, 'cost_price' => 14200000, 'stock' => 42, 'status' => 'active'],
        ];

        $products = [];
        $validSkus = array_column($productsData, 'sku');
        Product::whereNotIn('sku', $validSkus)->delete();
        foreach ($productsData as $row) {
            $products[] = Product::updateOrCreate(['sku' => $row['sku']], $row);
        }

        $monthlyTargets = [
            '2026-01' => 1850000000, '2026-02' => 1950000000, '2026-03' => 2100000000,
            '2026-04' => 2250000000, '2026-05' => 2400000000, '2026-06' => 2550000000,
            '2026-07' => 2700000000, '2026-08' => 2850000000, '2026-09' => 3000000000,
            '2026-10' => 3150000000, '2026-11' => 3300000000, '2026-12' => 3500000000,
        ];

        foreach ($monthlyTargets as $ym => $targetRev) {
            MonthlyTarget::updateOrCreate(
                ['year_month' => $ym],
                [
                    'target_revenue' => $targetRev,
                    'target_orders' => (int) round($targetRev / 18000000),
                    'notes' => 'Target Retail Bahan Bangunan ' . $ym,
                ]
            );
        }

        // Seed 200 Sales Person members with 3 specific roles:
        // Team Leader Sales, Sales Private Brand, Sales Supplier
        $firstNames = [
            'Raka', 'Nadia', 'Dimas', 'Siti', 'Bima', 'Clarissa', 'Putri', 'Alamsyah', 'Yuli', 'Agil',
            'Vinda', 'Azzzahra', 'Dicky', 'Pratessa', 'Zelfi', 'Rizza', 'Restari', 'Mohammad', 'Sandra', 'Nursabrina',
            'Febby', 'Listra', 'Dwi', 'Cindy', 'Afiah', 'Devi', 'Selvi', 'Agung', 'Mujiono', 'Iva',
            'Dodi', 'Hendra', 'Fajar', 'Dewi', 'Bagas', 'Tari', 'Reza', 'Indah', 'Yusuf', 'Rina',
        ];
        $lastNames = [
            'Mahendra', 'Kusuma', 'Pratama', 'Rahmawati', 'Santoso', 'Tan', 'Handayani', 'Marta', 'Akbar', 'Hervina',
            'Gitra', 'Asyunita', 'Paloma', 'Saputra', 'Nugroho', 'Azmi', 'Manurung', 'Fajrina', 'Junira', 'Asnita',
            'Oktarisa', 'Maulana', 'Hzizah', 'Ariansyah', 'Wijaya', 'Setiawan', 'Gunawan', 'Hartono', 'Pahlevi', 'Permata',
        ];
        $departments = [
            'Flooring & Doorway',
            'Plumbing & Bathroom',
            'Kitchen & Sanitary',
            'Hardware & Tools',
            'Home Appliances',
        ];
        $quotas = [120000000, 150000000, 180000000, 210000000, 240000000, 275000000];

        // Remove legacy SP-01..SP-06 if present
        SalesPerson::whereIn('code', ['SP-01', 'SP-02', 'SP-03', 'SP-04', 'SP-05', 'SP-06'])->delete();

        $salesPeople = [];
        for ($i = 1; $i <= 200; $i++) {
            $fn = $firstNames[($i - 1) % count($firstNames)];
            $ln = $lastNames[(($i - 1) * 7 + intdiv($i - 1, count($firstNames))) % count($lastNames)];
            $code = sprintf('SP-%03d', $i);

            if ($i % 10 === 1) {
                $roleTitle = 'Team Leader Sales';
                $commissionRate = 4.50;
                $quota = 240000000;
            } elseif ($i % 2 === 0) {
                $roleTitle = 'Sales Private Brand';
                $commissionRate = 4.00;
                $quota = $quotas[($i - 1) % count($quotas)];
            } else {
                $roleTitle = 'Sales Supplier';
                $commissionRate = 3.25;
                $quota = $quotas[($i - 1) % count($quotas)];
            }

            $salesPeople[] = SalesPerson::updateOrCreate(
                ['code' => $code],
                [
                    'name' => "{$fn} {$ln}",
                    'email' => strtolower("{$fn}.{$ln}.{$i}@ap1ippp.com"),
                    'phone' => sprintf('+62 812-%04d-%04d', 1000 + $i, 2000 + $i),
                    'region' => $departments[($i - 1) % count($departments)],
                    'role_title' => $roleTitle,
                    'monthly_quota' => $quota,
                    'commission_rate' => $commissionRate,
                    'status' => 'active',
                    'joined_at' => '2025-01-15',
                ]
            );
        }

        ProtectionSale::truncate();
        Sale::truncate();

        $baseDate = Carbon::create(2026, 12, 24, 10, 0, 0);
        $customers = [
            ['PT Karya Bangun Mandiri', 'Hendra Wijaya'],
            ['CV Graha Interior', 'Putri Anggraini'],
            ['Kontraktor Jaya Abadi', 'Fajar Nugroho'],
            ['Studio Arsitek Ruang', 'Dewi Lestari'],
            ['Proyek Villa Kemang', 'Agus Setiawan'],
            ['Renovasi Rumah Ibu Sari', 'Sari Melati'],
            ['PT Megah Konstruksi', 'Bagas Saputra'],
            ['Bapak Andi (Homeowner)', 'Andi Pratama'],
        ];
        $channels = ['Walk-in Retail', 'Kontraktor & Proyek', 'Member Pro', 'Omnichannel'];

        $rows = [];
        $inv = 1;
        $nowStr = now()->toDateTimeString();

        foreach ($salesPeople as $idx => $sp) {
            $prod = $products[$idx % count($products)];
            $cust = $customers[$idx % count($customers)];

            // Adjust qty based on unit price so revenue per order is realistic for retail building materials
            $baseMultiplier = $prod->unit_price < 1500000 ? 18 : ($prod->unit_price < 5000000 ? 5 : 2);

            if ($idx < 24) {
                $qty = $baseMultiplier * (4 + ($idx % 3));
            } elseif ($idx < 62) {
                $qty = $baseMultiplier * (2 + ($idx % 2));
            } elseif ($idx < 180) {
                $qty = $baseMultiplier;
            } else {
                $qty = 0;
            }

            if ($qty > 0) {
                $isToday = ($idx % 4 === 0);
                $soldAt = $isToday
                    ? $baseDate->copy()->setHour(8 + ($idx % 8))->setMinute($idx % 59)
                    : $baseDate->copy()->startOfMonth()->addDays(($idx % 22) + 1)->setHour(10);

                $total = $prod->unit_price * $qty;
                $profit = $total - ($prod->cost_price * $qty);

                $rows[] = [
                    'invoice_no' => sprintf('INV-2026-%05d', $inv++),
                    'customer_company' => $cust[0],
                    'customer_name' => $cust[1],
                    'sales_person_id' => $sp->id,
                    'product_id' => $prod->id,
                    'quantity' => $qty,
                    'unit_price' => $prod->unit_price,
                    'discount_amount' => 0,
                    'total_amount' => $total,
                    'profit_amount' => $profit,
                    'channel' => $channels[$idx % count($channels)],
                    'status' => ($idx % 12 === 0) ? 'processing' : 'paid',
                    'sold_at' => $soldAt->toDateTimeString(),
                    'notes' => 'Retail bahan bangunan — ' . $prod->category,
                    'created_at' => $nowStr,
                    'updated_at' => $nowStr,
                ];
            }

            // Previous month (Nov 2026) sale
            $prevProd = $products[($idx + 3) % count($products)];
            $prevBase = $prevProd->unit_price < 1500000 ? 15 : ($prevProd->unit_price < 5000000 ? 4 : 2);
            $prevQty = $prevBase * (1 + ($idx % 3));
            $prevTotal = $prevProd->unit_price * $prevQty;
            $prevProfit = $prevTotal - ($prevProd->cost_price * $prevQty);
            $prevSoldAt = $baseDate->copy()->subMonth()->startOfMonth()->addDays(($idx % 25) + 1);

            $rows[] = [
                'invoice_no' => sprintf('INV-2026-%05d', $inv++),
                'customer_company' => $cust[0],
                'customer_name' => $cust[1],
                'sales_person_id' => $sp->id,
                'product_id' => $prevProd->id,
                'quantity' => $prevQty,
                'unit_price' => $prevProd->unit_price,
                'discount_amount' => 0,
                'total_amount' => $prevTotal,
                'profit_amount' => $prevProfit,
                'channel' => $channels[($idx + 1) % count($channels)],
                'status' => 'paid',
                'sold_at' => $prevSoldAt->toDateTimeString(),
                'notes' => 'Retail bahan bangunan — ' . $prevProd->category,
                'created_at' => $nowStr,
                'updated_at' => $nowStr,
            ];
        }

        // Earlier months Jan-Oct 2026 for 12-month trend
        for ($m = 11; $m >= 2; $m--) {
            $mDate = $baseDate->copy()->subMonths($m)->startOfMonth();
            for ($k = 0; $k < 24; $k++) {
                $sp = $salesPeople[($m * 13 + $k) % 200];
                $prod = $products[($m + $k) % count($products)];
                $cust = $customers[$k % count($customers)];
                $base = $prod->unit_price < 1500000 ? 20 : ($prod->unit_price < 5000000 ? 6 : 3);
                $qty = $base * (1 + ($k % 3));
                $total = $prod->unit_price * $qty;
                $profit = $total - ($prod->cost_price * $qty);

                $rows[] = [
                    'invoice_no' => sprintf('INV-2026-%05d', $inv++),
                    'customer_company' => $cust[0],
                    'customer_name' => $cust[1],
                    'sales_person_id' => $sp->id,
                    'product_id' => $prod->id,
                    'quantity' => $qty,
                    'unit_price' => $prod->unit_price,
                    'discount_amount' => 0,
                    'total_amount' => $total,
                    'profit_amount' => $profit,
                    'channel' => $channels[$k % count($channels)],
                    'status' => 'paid',
                    'sold_at' => $mDate->copy()->addDays(($k % 24) + 1)->toDateTimeString(),
                    'notes' => 'Retail bahan bangunan — ' . $prod->category,
                    'created_at' => $nowStr,
                    'updated_at' => $nowStr,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            Sale::insert($chunk);
        }

        // Seed Protection Sales (Garansi Ekstra & Proteksi Produk Bangunan)
        $plansByCategory = [
            'Flooring' => ['Flooring & Tile Shield 5 Tahun', 60, 480000, 15000000],
            'Plumbing' => ['Plumbing & Pump Guard 3 Tahun', 36, 550000, 18000000],
            'Bathroom' => ['Sanitary Care+ 3 Tahun', 36, 620000, 20000000],
            'Doorway' => ['Smart Lock & Doorway Safe 2 Tahun', 24, 450000, 12000000],
            'Kitchen' => ['Kitchen Built-in Protection 3 Tahun', 36, 690000, 22000000],
            'Hardware & Sanitary' => ['Hardware & Power Tools Care 2 Tahun', 24, 390000, 10000000],
            'Appliances' => ['Appliances Total Care+ 3 Tahun', 36, 950000, 35000000],
        ];

        $decSales = Sale::with('product')
            ->whereBetween('sold_at', ['2026-12-01 00:00:00', '2026-12-31 23:59:59'])
            ->whereIn('status', ['paid', 'processing'])
            ->get();

        $protRows = [];
        $pol = 1;
        foreach ($decSales as $idx => $sale) {
            if ($idx % 5 === 4) {
                continue; // ~80% attach rate for realistic protection analytics
            }
            $cat = $sale->product?->category ?? 'Appliances';
            $plan = $plansByCategory[$cat] ?? $plansByCategory['Appliances'];

            $protRows[] = [
                'policy_no' => sprintf('PRT-2026-%05d', $pol++),
                'sale_id' => $sale->id,
                'sales_person_id' => $sale->sales_person_id,
                'product_id' => $sale->product_id,
                'customer_name' => $sale->customer_name,
                'customer_company' => $sale->customer_company,
                'plan_name' => $plan[0],
                'coverage_months' => $plan[1],
                'premium_amount' => $plan[2],
                'coverage_limit' => $plan[3],
                'status' => ($idx % 19 === 0) ? 'claimed' : (($idx % 11 === 0) ? 'pending' : 'active'),
                'sold_at' => $sale->sold_at->toDateTimeString(),
                'created_at' => $nowStr,
                'updated_at' => $nowStr,
            ];
        }

        foreach (array_chunk($protRows, 100) as $chunk) {
            ProtectionSale::insert($chunk);
        }
    }
}
