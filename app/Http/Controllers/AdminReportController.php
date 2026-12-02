<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Models\Loan;
use App\Models\ItemReturn;
use App\Models\ItemMovement;
use App\Models\ReturnDetail;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    /**
     * Menampilkan halaman utama laporan.
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * Laporan peminjaman berdasarkan tanggal peminjaman.
     */
    public function loansPdf(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $loans = Loan::with([
            'user',
            'details.item',
        ])
            ->whereBetween('loan_date', [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->orderBy('loan_date')
            ->orderBy('loan_code')
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf.loans', [
            'loans' => $loans,
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman.pdf');
    }

    /**
     * Laporan pengembalian berdasarkan tanggal pengembalian.
     */
    public function returnsPdf(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $returns = ItemReturn::with([
            'loan.user',
            'receiver',
            'details.loanDetail.item',
        ])
            ->whereBetween('return_date', [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->orderBy('return_date')
            ->orderBy('return_code')
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf.returns', [
            'returns' => $returns,
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengembalian.pdf');
    }

    /**
     * Laporan barang masuk.
     *
     * Mencakup:
     * - stock_in dengan quantity positif.
     * - return_in dengan quantity positif.
     * - stock_adjustment dengan quantity positif.
     *
     * initial_stock tidak dimasukkan.
     */
    public function stockInPdf(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $movements = ItemMovement::with([
            'item',
            'user',
        ])
            ->whereIn('movement_type', [
                'stock_in',
                'return_in',
                'stock_adjustment',
            ])
            ->where('quantity', '>', 0)
            ->whereBetween('created_at', [
                $filters['start_date'] . ' 00:00:00',
                $filters['end_date'] . ' 23:59:59',
            ])
            ->orderBy('created_at')
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf.stock-in', [
            'movements' => $movements,
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-barang-masuk.pdf');
    }

    /**
     * Laporan barang keluar.
     *
     * Mencakup:
     * - loan_out dengan quantity negatif.
     * - stock_adjustment dengan quantity negatif.
     */
    public function stockOutPdf(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $movements = ItemMovement::with([
            'item',
            'user',
            'loan',
        ])
            ->whereIn('movement_type', [
                'loan_out',
                'stock_adjustment',
            ])
            ->where('quantity', '<', 0)
            ->whereBetween('created_at', [
                $filters['start_date'] . ' 00:00:00',
                $filters['end_date'] . ' 23:59:59',
            ])
            ->orderBy('created_at')
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf.stock-out', [
            'movements' => $movements,
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-barang-keluar.pdf');
    }

    /**
     * Laporan barang rusak.
     *
     * Hanya kondisi damaged.
     * Barang dengan kondisi lost tidak dimasukkan.
     */
    public function damagedPdf(ReportFilterRequest $request)
    {
        $filters = $request->validated();

        $damagedItems = ReturnDetail::with([
            'itemReturn.loan.user',
            'itemReturn.receiver',
            'loanDetail.item',
        ])
            ->where('condition', 'damaged')
            ->whereHas('itemReturn', function ($query) use ($filters) {
                $query->whereBetween('return_date', [
                    $filters['start_date'],
                    $filters['end_date'],
                ]);
            })
            ->orderBy('created_at')
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf.damaged', [
            'damagedItems' => $damagedItems,
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-barang-rusak.pdf');
    }
}
