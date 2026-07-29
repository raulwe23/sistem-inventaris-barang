<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-1">Laporan Transaksi</h3>
                <p class="text-sm text-gray-500 mb-4">Filter berdasarkan tanggal (opsional), lalu unduh dalam format PDF atau Excel.</p>

                <form class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date"
                            class="mt-1 block border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date"
                            class="mt-1 block border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="downloadReport('pdf')"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                            Unduh PDF
                        </button>
                        <button type="button" onclick="downloadReport('excel')"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                            Unduh Excel
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-1">Laporan Stok Barang</h3>
                <p class="text-sm text-gray-500 mb-4">Snapshot stok seluruh barang saat ini.</p>

                <a href="{{ route('reports.stock.pdf') }}"
                    class="inline-block px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                    Unduh PDF
                </a>
            </div>

        </div>
    </div>

    <script>
        function downloadReport(format) {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            const params = new URLSearchParams();
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);

            const routeName = format === 'pdf'
                ? "{{ route('reports.transactions.pdf') }}"
                : "{{ route('reports.transactions.excel') }}";

            window.location.href = routeName + '?' + params.toString();
        }
    </script>
</x-app-layout>
