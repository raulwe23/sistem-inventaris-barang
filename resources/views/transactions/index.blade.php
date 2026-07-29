<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Transaksi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Riwayat Transaksi Stok</h3>
                    <a href="{{ route('transactions.create') }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        + Tambah Transaksi
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Tanggal</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Barang</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Jenis</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Jumlah</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Catatan</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td class="px-4 py-2 text-gray-700">
                                        {{ $transaction->transaction_date->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-2 text-gray-700">
                                        {{ $transaction->item->name ?? '(barang dihapus)' }}
                                    </td>
                                    <td class="px-4 py-2">
                                        @if ($transaction->type === 'in')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Masuk</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-gray-700">{{ $transaction->quantity }}</td>
                                    <td class="px-4 py-2 text-gray-500">{{ $transaction->note ?? '-' }}</td>
                                    <td class="px-4 py-2">
                                        <div class="flex items-center gap-3">
                                            @if(auth()->user()->hasPermission('transactions.edit'))
                                            <a href="{{ route('transactions.edit', $transaction) }}"
                                                class="text-green-600 hover:underline">Edit</a>
                                            @endif
                                            @if(auth()->user()->hasPermission('transactions.delete'))
                                            <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
                                                onsubmit="return confirm('Hapus transaksi ini? Stok akan disesuaikan kembali.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
