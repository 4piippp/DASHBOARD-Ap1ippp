<?php

namespace App\Http\Controllers;

use App\Models\MonthlyTarget;
use App\Models\Product;
use App\Models\ProtectionSale;
use App\Models\Sale;
use App\Models\SalesPerson;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->string('period', 'month')->toString();
        $now = Carbon::create(2026, 12, 24, 23, 59, 59);

        [$start, $prevStart, $prevEnd, $periodLabel] = match ($period) {
            'quarter' => [
                $now->copy()->startOfQuarter(),
                $now->copy()->subQuarter()->startOfQuarter(),
                $now->copy()->subQuarter()->endOfQuarter(),
                'Q4 2026',
            ],
            'year' => [
                $now->copy()->startOfYear(),
                $now->copy()->subYear()->startOfYear(),
                $now->copy()->subYear()->endOfYear(),
                'FY 2026',
            ],
            default => [
                $now->copy()->startOfMonth(),
                $now->copy()->subMonth()->startOfMonth(),
                $now->copy()->subMonth()->endOfMonth(),
                'Desember 2026',
            ],
        };

        $validStatuses = ['paid', 'processing'];

        $currentQuery = Sale::whereBetween('sold_at', [$start, $now])->whereIn('status', $validStatuses);
        $prevQuery = Sale::whereBetween('sold_at', [$prevStart, $prevEnd])->whereIn('status', $validStatuses);

        $omset = (int) $currentQuery->sum('total_amount');
        $profit = (int) $currentQuery->sum('profit_amount');
        $orderCount = (int) $currentQuery->count();
        $avgOrder = $orderCount > 0 ? (int) round($omset / $orderCount) : 0;

        $prevOmset = (int) $prevQuery->sum('total_amount');
        $prevOrders = (int) $prevQuery->count();

        $growthPct = $prevOmset > 0 ? round((($omset - $prevOmset) / $prevOmset) * 100, 1) : 12.4;
        $orderGrowthPct = $prevOrders > 0 ? round((($orderCount - $prevOrders) / $prevOrders) * 100, 1) : 8.0;
        $marginPct = $omset > 0 ? round(($profit / $omset) * 100, 1) : 0;

        $targetQuery = MonthlyTarget::query();
        if ($period === 'month') {
            $targetRevenue = (int) ($targetQuery->where('year_month', '2026-12')->value('target_revenue') ?? 1230000000);
        } elseif ($period === 'quarter') {
            $targetRevenue = (int) $targetQuery->whereIn('year_month', ['2026-10', '2026-11', '2026-12'])->sum('target_revenue');
        } else {
            $targetRevenue = (int) $targetQuery->sum('target_revenue');
        }

        $targetAttainment = $targetRevenue > 0 ? round(($omset / $targetRevenue) * 100, 1) : 0;

        // 12-month series for chart
        $monthlySeries = [];
        for ($m = 11; $m >= 0; $m--) {
            $mStart = $now->copy()->subMonths($m)->startOfMonth();
            $mEnd = $mStart->copy()->endOfMonth();
            $ym = $mStart->format('Y-m');
            $rev = (int) Sale::whereBetween('sold_at', [$mStart, $mEnd])
                ->whereIn('status', $validStatuses)
                ->sum('total_amount');
            $tgt = (int) (MonthlyTarget::where('year_month', $ym)->value('target_revenue') ?? 800000000);

            $monthlySeries[] = [
                'label' => $mStart->format('M'),
                'year_month' => $ym,
                'revenue' => $rev,
                'target' => $tgt,
            ];
        }

        // Channel breakdown
        $channels = Sale::whereBetween('sold_at', [$start, $now])
            ->whereIn('status', $validStatuses)
            ->select('channel', DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('channel')
            ->orderByDesc('revenue')
            ->get();

        // Top sales people for the selected period
        $topSalesPeople = SalesPerson::withSum(['sales as period_revenue' => function ($q) use ($start, $now, $validStatuses) {
            $q->whereBetween('sold_at', [$start, $now])->whereIn('status', $validStatuses);
        }], 'total_amount')
            ->withCount(['sales as period_orders' => function ($q) use ($start, $now, $validStatuses) {
                $q->whereBetween('sold_at', [$start, $now])->whereIn('status', $validStatuses);
            }])
            ->orderByDesc('period_revenue')
            ->get();

        $recentSales = Sale::with(['salesPerson', 'product'])
            ->orderByDesc('sold_at')
            ->limit(8)
            ->get();

        $salesPeopleList = SalesPerson::orderBy('name')->get();
        $productsList = Product::orderBy('name')->get();

        // Build Sales Detail TY vs Budget TY using 3 fast aggregated queries (scales cleanly to 200+ members)
        $tyBySp = Sale::whereBetween('sold_at', [$start, $now])
            ->whereIn('status', $validStatuses)
            ->select('sales_person_id', DB::raw('SUM(total_amount) as total'))
            ->groupBy('sales_person_id')
            ->pluck('total', 'sales_person_id');

        $lyBySp = Sale::whereBetween('sold_at', [$prevStart, $prevEnd])
            ->whereIn('status', $validStatuses)
            ->select('sales_person_id', DB::raw('SUM(total_amount) as total'))
            ->groupBy('sales_person_id')
            ->pluck('total', 'sales_person_id');

        $todayBySp = Sale::whereDate('sold_at', $now->toDateString())
            ->whereIn('status', $validStatuses)
            ->select('sales_person_id', DB::raw('SUM(total_amount) as total'))
            ->groupBy('sales_person_id')
            ->pluck('total', 'sales_person_id');

        $schedules = ['S', 'JP2', 'P', 'L'];
        $salesDetails = $salesPeopleList->map(function ($sp, $idx) use ($tyBySp, $lyBySp, $todayBySp, $schedules) {
            $salesTy = (int) ($tyBySp[$sp->id] ?? 0);
            $salesLy = (int) ($lyBySp[$sp->id] ?? 0);
            $todaySale = (int) ($todayBySp[$sp->id] ?? 0);

            $budgetTy = (int) $sp->monthly_quota;
            $gapBudget = $salesTy - $budgetTy;
            $attainmentPct = $budgetTy > 0 ? round(($salesTy / $budgetTy) * 100, 1) : 0;
            $growthMtd = $salesLy > 0 ? round((($salesTy - $salesLy) / $salesLy) * 100, 1) : ($salesTy > 0 ? 100.0 : 0.0);

            $statusLabel = 'Perlu Push';
            $statusKey = 'warning';
            if ($attainmentPct >= 100) {
                $statusLabel = 'Tercapai';
                $statusKey = 'ready';
            } elseif ($attainmentPct >= 80) {
                $statusLabel = 'Mendekati';
                $statusKey = 'near';
            }

            return [
                'id' => $sp->id,
                'code' => $sp->code,
                'name' => strtoupper($sp->name),
                'role_title' => $sp->role_title,
                'zone' => $sp->region,
                'schedule' => $schedules[$idx % count($schedules)],
                'budget_ty' => $budgetTy,
                'sales_ty' => $salesTy,
                'gap_budget' => $gapBudget,
                'attainment_pct' => $attainmentPct,
                'sales_ly' => $salesLy,
                'growth_mtd' => $growthMtd,
                'today_sale' => $todaySale,
                'status_label' => $statusLabel,
                'status_key' => $statusKey,
            ];
        })->sortByDesc('attainment_pct')->values();

        $top15Sales = $salesDetails->take(15)->values();
        $totalSalesCode = $salesDetails->count();
        $activeSalesCode = $salesDetails->where('sales_ty', '>', 0)->count();
        $tercapaiCount = $salesDetails->where('attainment_pct', '>=', 100)->count();
        $mendekatiCount = $salesDetails->filter(fn($r) => $r['attainment_pct'] >= 80 && $r['attainment_pct'] < 100)->count();
        $perluPerhatianCount = $salesDetails->where('attainment_pct', '<', 80)->count();
        $noSaleCount = $salesDetails->where('today_sale', 0)->count();

        return view('dashboard.index', compact(
            'period',
            'periodLabel',
            'omset',
            'profit',
            'orderCount',
            'avgOrder',
            'growthPct',
            'orderGrowthPct',
            'marginPct',
            'targetRevenue',
            'targetAttainment',
            'monthlySeries',
            'channels',
            'topSalesPeople',
            'recentSales',
            'salesPeopleList',
            'productsList',
            'salesDetails',
            'top15Sales',
            'totalSalesCode',
            'activeSalesCode',
            'tercapaiCount',
            'mendekatiCount',
            'perluPerhatianCount',
            'noSaleCount'
        ));
    }

    public function sales(Request $request): View
    {
        $search = trim($request->string('search', '')->toString());
        $status = $request->string('status', 'all')->toString();
        $channel = $request->string('channel', 'all')->toString();
        $salesPersonId = $request->string('sales_person_id', 'all')->toString();

        $query = Sale::with(['salesPerson', 'product'])->orderByDesc('sold_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                    ->orWhere('customer_company', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($channel !== 'all') {
            $query->where('channel', $channel);
        }

        if ($salesPersonId !== 'all') {
            $query->where('sales_person_id', $salesPersonId);
        }

        $totalFilteredOmset = (int) (clone $query)->sum('total_amount');
        $totalFilteredCount = (int) (clone $query)->count();
        $sales = $query->paginate(15)->withQueryString();

        $salesPeople = SalesPerson::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('dashboard.sales', compact(
            'sales',
            'search',
            'status',
            'channel',
            'salesPersonId',
            'totalFilteredOmset',
            'totalFilteredCount',
            'salesPeople',
            'products'
        ));
    }

    public function storeSale(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_company' => ['required', 'string', 'max:120'],
            'customer_name' => ['required', 'string', 'max:120'],
            'sales_person_id' => ['required', 'exists:sales_people,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'discount_amount' => ['nullable', 'integer', 'min:0'],
            'channel' => ['required', 'string', 'max:48'],
            'status' => ['required', 'in:paid,processing,pending,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $discount = (int) ($data['discount_amount'] ?? 0);
        $gross = $product->unit_price * $data['quantity'];
        $total = max(0, $gross - $discount);
        $profit = $total - ($product->cost_price * $data['quantity']);

        $nextId = (Sale::max('id') ?? 0) + 1;

        Sale::create([
            'invoice_no' => sprintf('INV-2026-%04d', $nextId),
            'customer_company' => $data['customer_company'],
            'customer_name' => $data['customer_name'],
            'sales_person_id' => $data['sales_person_id'],
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
            'unit_price' => $product->unit_price,
            'discount_amount' => $discount,
            'total_amount' => $total,
            'profit_amount' => $profit,
            'channel' => $data['channel'],
            'status' => $data['status'],
            'sold_at' => now(),
            'notes' => $data['notes'] ?? null,
        ]);

        if ($product->stock >= $data['quantity']) {
            $product->decrement('stock', $data['quantity']);
        }

        return back()->with('status', 'Transaksi penjualan baru berhasil dicatat.');
    }

    public function updateSaleStatus(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:paid,processing,pending,cancelled'],
        ]);

        $sale->update(['status' => $validated['status']]);

        return back()->with('status', "Status {$sale->invoice_no} diperbarui menjadi {$validated['status']}.");
    }

    public function exportSales(Request $request): StreamedResponse
    {
        $sales = Sale::with(['salesPerson', 'product'])->orderByDesc('sold_at')->get();

        return response()->streamDownload(function () use ($sales) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Invoice', 'Tanggal', 'Perusahaan', 'PIC', 'Produk', 'Qty', 'Sales Person', 'Channel', 'Total Omset', 'Profit', 'Status']);

            foreach ($sales as $sale) {
                fputcsv($handle, [
                    $sale->invoice_no,
                    $sale->sold_at->format('Y-m-d H:i'),
                    $sale->customer_company,
                    $sale->customer_name,
                    $sale->product?->name ?? '-',
                    $sale->quantity,
                    $sale->salesPerson?->name ?? '-',
                    $sale->channel,
                    $sale->total_amount,
                    $sale->profit_amount,
                    $sale->status,
                ]);
            }

            fclose($handle);
        }, 'ap1ippp-sales-ledger.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function salesPeople(Request $request): View
    {
        $region = $request->string('region', 'all')->toString();
        $now = Carbon::create(2026, 12, 24, 23, 59, 59);
        $monthStart = $now->copy()->startOfMonth();

        $query = SalesPerson::withSum(['sales as month_revenue' => function ($q) use ($monthStart, $now) {
            $q->whereBetween('sold_at', [$monthStart, $now])->whereIn('status', ['paid', 'processing']);
        }], 'total_amount')
            ->withSum(['sales as ytd_revenue' => function ($q) {
                $q->whereIn('status', ['paid', 'processing']);
            }], 'total_amount')
            ->withCount(['sales as month_orders' => function ($q) use ($monthStart, $now) {
                $q->whereBetween('sold_at', [$monthStart, $now])->whereIn('status', ['paid', 'processing']);
            }])
            ->orderByDesc('month_revenue');

        if ($region !== 'all') {
            $query->where('region', $region);
        }

        $salesPeople = $query->get();
        $regions = SalesPerson::distinct()->pluck('region');

        return view('dashboard.sales-people', compact('salesPeople', 'regions', 'region'));
    }

    public function storeSalesPerson(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:sales_people,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'region' => ['required', 'string', 'max:64'],
            'role_title' => ['required', 'string', 'max:80'],
            'monthly_quota' => ['required', 'integer', 'min:1000000'],
            'commission_rate' => ['required', 'numeric', 'min:0.5', 'max:25'],
        ]);

        $nextNum = (SalesPerson::max('id') ?? 0) + 1;

        SalesPerson::create([
            'code' => sprintf('SP-%02d', $nextNum),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'region' => $data['region'],
            'role_title' => $data['role_title'],
            'monthly_quota' => $data['monthly_quota'],
            'commission_rate' => $data['commission_rate'],
            'status' => 'active',
            'joined_at' => now()->toDateString(),
        ]);

        return back()->with('status', 'Sales person baru berhasil ditambahkan.');
    }

    public function growth(): View
    {
        $now = Carbon::create(2026, 12, 24, 23, 59, 59);
        $validStatuses = ['paid', 'processing'];

        $months = [];
        $prevRev = null;
        for ($m = 11; $m >= 0; $m--) {
            $mStart = $now->copy()->subMonths($m)->startOfMonth();
            $mEnd = $mStart->copy()->endOfMonth();
            $ym = $mStart->format('Y-m');

            $rev = (int) Sale::whereBetween('sold_at', [$mStart, $mEnd])->whereIn('status', $validStatuses)->sum('total_amount');
            $prof = (int) Sale::whereBetween('sold_at', [$mStart, $mEnd])->whereIn('status', $validStatuses)->sum('profit_amount');
            $orders = (int) Sale::whereBetween('sold_at', [$mStart, $mEnd])->whereIn('status', $validStatuses)->count();
            $target = (int) (MonthlyTarget::where('year_month', $ym)->value('target_revenue') ?? 800000000);

            $momGrowth = ($prevRev && $prevRev > 0) ? round((($rev - $prevRev) / $prevRev) * 100, 1) : null;
            $prevRev = $rev;

            $months[] = [
                'label' => $mStart->format('M Y'),
                'short' => $mStart->format('M'),
                'revenue' => $rev,
                'profit' => $prof,
                'orders' => $orders,
                'target' => $target,
                'attainment' => $target > 0 ? round(($rev / $target) * 100, 1) : 0,
                'mom_growth' => $momGrowth,
            ];
        }

        $totalYtdRevenue = collect($months)->sum('revenue');
        $totalYtdProfit = collect($months)->sum('profit');
        $totalYtdTarget = collect($months)->sum('target');

        $regionBreakdown = Sale::join('sales_people', 'sales.sales_person_id', '=', 'sales_people.id')
            ->whereIn('sales.status', $validStatuses)
            ->select('sales_people.region', DB::raw('SUM(sales.total_amount) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('sales_people.region')
            ->orderByDesc('revenue')
            ->get();

        $categoryBreakdown = Sale::join('products', 'sales.product_id', '=', 'products.id')
            ->whereIn('sales.status', $validStatuses)
            ->select('products.category', DB::raw('SUM(sales.total_amount) as revenue'), DB::raw('SUM(sales.profit_amount) as profit'))
            ->groupBy('products.category')
            ->orderByDesc('revenue')
            ->get();

        return view('dashboard.growth', compact(
            'months',
            'totalYtdRevenue',
            'totalYtdProfit',
            'totalYtdTarget',
            'regionBreakdown',
            'categoryBreakdown'
        ));
    }

    public function management(): View
    {
        $products = Product::orderBy('category')->orderBy('name')->get();
        $targets = MonthlyTarget::orderByDesc('year_month')->get();

        return view('dashboard.management', compact('products', 'targets'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:32', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:64'],
            'unit_price' => ['required', 'integer', 'min:10000'],
            'cost_price' => ['required', 'integer', 'min:5000'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        Product::create([
            ...$data,
            'status' => $data['stock'] <= 15 ? 'low_stock' : 'active',
        ]);

        return back()->with('status', 'Produk baru berhasil ditambahkan ke katalog.');
    }

    public function updateTarget(Request $request, MonthlyTarget $target): RedirectResponse
    {
        $data = $request->validate([
            'target_revenue' => ['required', 'integer', 'min:1000000'],
            'target_orders' => ['required', 'integer', 'min:1'],
        ]);

        $target->update($data);

        return back()->with('status', "Target bulan {$target->year_month} berhasil diperbarui.");
    }

    public function protection(Request $request): View
    {
        $status = $request->string('status', 'all')->toString();
        $plan = $request->string('plan', 'all')->toString();

        $query = ProtectionSale::with(['salesPerson', 'product'])->orderByDesc('sold_at');
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        if ($plan !== 'all') {
            $query->where('plan_name', $plan);
        }

        $totalPolicies = ProtectionSale::count();
        $totalPremium = (int) ProtectionSale::sum('premium_amount');
        $activePolicies = ProtectionSale::where('status', 'active')->count();
        $claimedPolicies = ProtectionSale::where('status', 'claimed')->count();
        $decOrders = Sale::whereBetween('sold_at', ['2026-12-01 00:00:00', '2026-12-31 23:59:59'])
            ->whereIn('status', ['paid', 'processing'])
            ->count();
        $attachRate = $decOrders > 0 ? round(($totalPolicies / $decOrders) * 100, 1) : 0;

        $planBreakdown = ProtectionSale::select(
            'plan_name',
            DB::raw('COUNT(*) as total_policies'),
            DB::raw('SUM(premium_amount) as total_premium')
        )
            ->groupBy('plan_name')
            ->orderByDesc('total_premium')
            ->get();

        $protections = $query->paginate(20)->withQueryString();
        $plans = ProtectionSale::distinct()->pluck('plan_name');
        $salesPeople = SalesPerson::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('dashboard.protection', compact(
            'protections',
            'plans',
            'status',
            'plan',
            'totalPolicies',
            'totalPremium',
            'activePolicies',
            'claimedPolicies',
            'attachRate',
            'planBreakdown',
            'salesPeople',
            'products'
        ));
    }

    public function storeProtection(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sales_person_id' => ['required', 'exists:sales_people,id'],
            'product_id' => ['required', 'exists:products,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_company' => ['required', 'string', 'max:120'],
            'plan_name' => ['required', 'string', 'max:120'],
            'coverage_months' => ['required', 'integer', 'min:12', 'max:60'],
            'premium_amount' => ['required', 'integer', 'min:50000'],
            'coverage_limit' => ['required', 'integer', 'min:500000'],
        ]);

        $nextNum = (ProtectionSale::max('id') ?? 0) + 1;

        ProtectionSale::create([
            'policy_no' => sprintf('PRT-2026-%05d', $nextNum),
            'sales_person_id' => $data['sales_person_id'],
            'product_id' => $data['product_id'],
            'customer_name' => $data['customer_name'],
            'customer_company' => $data['customer_company'],
            'plan_name' => $data['plan_name'],
            'coverage_months' => $data['coverage_months'],
            'premium_amount' => $data['premium_amount'],
            'coverage_limit' => $data['coverage_limit'],
            'status' => 'active',
            'sold_at' => now(),
        ]);

        return back()->with('status', 'Polis Penjualan Protection baru berhasil diterbitkan.');
    }

    public function incentives(Request $request): View
    {
        $role = $request->string('role', 'all')->toString();
        $search = trim($request->string('search', '')->toString());

        $now = Carbon::create(2026, 12, 24, 23, 59, 59);
        $monthStart = $now->copy()->startOfMonth();
        $validStatuses = ['paid', 'processing'];

        $salesBySp = Sale::whereBetween('sold_at', [$monthStart, $now])
            ->whereIn('status', $validStatuses)
            ->select('sales_person_id', DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('sales_person_id')
            ->get()
            ->keyBy('sales_person_id');

        $protBySp = ProtectionSale::select('sales_person_id', DB::raw('SUM(premium_amount) as premium'), DB::raw('COUNT(*) as policies'))
            ->groupBy('sales_person_id')
            ->get()
            ->keyBy('sales_person_id');

        $allMembers = SalesPerson::orderBy('code')->get()->map(function ($sp) use ($salesBySp, $protBySp) {
            $rev = (int) ($salesBySp[$sp->id]->revenue ?? 0);
            $orders = (int) ($salesBySp[$sp->id]->orders ?? 0);
            $protPrem = (int) ($protBySp[$sp->id]->premium ?? 0);
            $protCount = (int) ($protBySp[$sp->id]->policies ?? 0);

            $attainment = $sp->monthly_quota > 0 ? round(($rev / $sp->monthly_quota) * 100, 1) : 0;
            $baseCommission = (int) round($rev * ($sp->commission_rate / 100));
            $quotaBonus = $attainment >= 100 ? (int) round($rev * 0.015) : ($attainment >= 85 ? (int) round($rev * 0.005) : 0);
            $protectionBonus = (int) round($protPrem * 0.10);
            $leaderOverride = $sp->role_title === 'Team Leader Sales' ? 2500000 : 0;
            $totalIncentive = $baseCommission + $quotaBonus + $protectionBonus + $leaderOverride;

            return [
                'code' => $sp->code,
                'name' => $sp->name,
                'role_title' => $sp->role_title,
                'region' => $sp->region,
                'revenue' => $rev,
                'orders' => $orders,
                'quota' => $sp->monthly_quota,
                'attainment' => $attainment,
                'commission_rate' => $sp->commission_rate,
                'base_commission' => $baseCommission,
                'quota_bonus' => $quotaBonus,
                'protection_count' => $protCount,
                'protection_bonus' => $protectionBonus,
                'leader_override' => $leaderOverride,
                'total_incentive' => $totalIncentive,
            ];
        });

        $totalPool = $allMembers->sum('total_incentive');
        $avgIncentive = $allMembers->count() > 0 ? (int) round($totalPool / $allMembers->count()) : 0;
        $topEarner = $allMembers->sortByDesc('total_incentive')->first();
        $roleBreakdown = $allMembers->groupBy('role_title')->map(fn($group, $r) => [
            'role' => $r,
            'count' => $group->count(),
            'total_incentive' => $group->sum('total_incentive'),
            'avg_incentive' => (int) round($group->avg('total_incentive')),
        ])->values();

        $filtered = $allMembers->filter(function ($item) use ($role, $search) {
            if ($role !== 'all' && $item['role_title'] !== $role) {
                return false;
            }
            if ($search !== '' && !str_contains(strtolower($item['name'] . ' ' . $item['code']), strtolower($search))) {
                return false;
            }
            return true;
        })->sortByDesc('total_incentive')->values();

        $roles = ['Team Leader Sales', 'Sales Private Brand', 'Sales Supplier'];

        return view('dashboard.incentives', compact(
            'filtered',
            'roles',
            'role',
            'search',
            'totalPool',
            'avgIncentive',
            'topEarner',
            'roleBreakdown'
        ));
    }
}
