<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\ReturnDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        // ==========================================
        // 1. STATISTIK DASHBOARD
        // ==========================================

        $totalCategories = Category::count();

        $totalItems = Item::count();

        $totalStock = Item::sum('stock');

        $pendingLoans = Loan::where('status', 'pending')->count();

        // Mengambil lima peminjaman terbaru.
        $latestLoans = Loan::with('user')
            ->withCount('details')
            ->latest()
            ->take(5)
            ->get();


        // ==========================================
        // 2. PERIODE ANALITIK
        // ==========================================

        $periodStart = now()
            ->subMonthNoOverflow()
            ->startOfDay();

        $periodEnd = now()->endOfDay();


        // ==========================================
        // 3. ANALITIK BARANG PALING SERING DIPINJAM
        // ==========================================

        // Query dasar untuk menghitung jumlah barang
        // yang benar-benar sudah diserahkan.
        $borrowedItemsQuery = DB::table('loan_details')
            ->join('loans', 'loan_details.loan_id', '=', 'loans.id')
            ->join('items', 'loan_details.item_id', '=', 'items.id')
            ->where('loan_details.quantity_issued', '>', 0);

        // Lima barang paling sering dipinjam
        // selama satu bulan terakhir.
        $borrowedItemsLastMonth = (clone $borrowedItemsQuery)
            ->whereBetween('loans.loan_date', [
                $periodStart->toDateString(),
                $periodEnd->toDateString(),
            ])
            ->select(
                'items.id',
                'items.code',
                'items.name'
            )
            ->selectRaw(
                'SUM(loan_details.quantity_issued) as total_borrowed'
            )
            ->groupBy(
                'items.id',
                'items.code',
                'items.name'
            )
            ->orderByDesc('total_borrowed')
            ->limit(5)
            ->get();

        // Lima barang paling sering dipinjam
        // sepanjang riwayat aplikasi.
        $borrowedItemsTotal = (clone $borrowedItemsQuery)
            ->select(
                'items.id',
                'items.code',
                'items.name'
            )
            ->selectRaw(
                'SUM(loan_details.quantity_issued) as total_borrowed'
            )
            ->groupBy(
                'items.id',
                'items.code',
                'items.name'
            )
            ->orderByDesc('total_borrowed')
            ->limit(5)
            ->get();

        $itemBorrowAnalytics = [
            'last_month' => $borrowedItemsLastMonth,
            'total' => $borrowedItemsTotal,
        ];


        // ==========================================
        // 4. ANALITIK KONDISI BARANG
        // ==========================================

        // Menghitung kondisi barang berdasarkan
        // transaksi pengembalian satu bulan terakhir.
        $conditionLastMonth = ReturnDetail::query()
            ->whereHas('itemReturn', function ($query) use ($periodStart, $periodEnd) {
                $query->whereBetween('return_date', [
                    $periodStart->toDateString(),
                    $periodEnd->toDateString(),
                ]);
            })
            ->selectRaw('`condition`, SUM(quantity_returned) as total')
            ->groupBy('condition')
            ->pluck('total', 'condition');

        // Menghitung kondisi barang sepanjang riwayat.
        $conditionTotal = ReturnDetail::query()
            ->selectRaw('`condition`, SUM(quantity_returned) as total')
            ->groupBy('condition')
            ->pluck('total', 'condition');

        $conditionAnalytics = [];

        foreach (['good', 'damaged', 'lost'] as $condition) {
            $conditionAnalytics[$condition] = [
                'last_month' => (int) ($conditionLastMonth[$condition] ?? 0),
                'total' => (int) ($conditionTotal[$condition] ?? 0),
            ];
        }


        // ==========================================
        // 5. KIRIM DATA KE DASHBOARD
        // ==========================================

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalItems',
            'totalStock',
            'pendingLoans',
            'latestLoans',
            'itemBorrowAnalytics',
            'conditionAnalytics'
        ));
    }
}
