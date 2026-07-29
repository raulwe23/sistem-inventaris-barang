<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .subtitle { font-size: 11px; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        .badge-in { color: #15803d; font-weight: bold; }
        .badge-out { color: #b91c1c; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 10px; color: #888; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi Barang</h1>
    <div class="subtitle">
        Periode:
        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }}
        s/d
        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
        &mdash; Dicetak pada {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $transaction->item->code ?? '-' }}</td>
                    <td>{{ $transaction->item->name ?? '(barang dihapus)' }}</td>
                    <td class="{{ $transaction->type === 'in' ? 'badge-in' : 'badge-out' }}">
                        {{ $transaction->type === 'in' ? 'Masuk' : 'Keluar' }}
                    </td>
                    <td>{{ $transaction->quantity }}</td>
                    <td>{{ $transaction->note ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total transaksi: {{ $transactions->count() }}
    </div>
</body>
</html>
