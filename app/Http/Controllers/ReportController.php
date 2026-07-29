<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsExport;
use App\Models\Item;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function transactionsPdf(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Transaction::with('item')->orderBy('transaction_date');

        if (!empty($validated['start_date'])) {
            $query->whereDate('transaction_date', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('transaction_date', '<=', $validated['end_date']);
        }

        $transactions = $query->get();

        $pdf = Pdf::loadView('reports.transactions-pdf', [
            'transactions' => $transactions,
            'startDate' => $validated['start_date'] ?? null,
            'endDate' => $validated['end_date'] ?? null,
        ]);

        return $pdf->download('laporan-transaksi-' . now()->format('Y-m-d') . '.pdf');
    }

    public function transactionsExcel(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        return Excel::download(
            new TransactionsExport($validated['start_date'] ?? null, $validated['end_date'] ?? null),
            'laporan-transaksi-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function stockPdf()
    {
        $items = Item::with('category')->orderBy('name')->get();

        $pdf = Pdf::loadView('reports.stock-pdf', [
            'items' => $items,
        ]);

        return $pdf->download('laporan-stok-' . now()->format('Y-m-d') . '.pdf');
    }
}
