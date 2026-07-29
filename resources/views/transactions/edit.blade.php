<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Transaksi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-4 bg-gray-50 border border-gray-200 text-gray-600 text-sm px-4 py-3 rounded">
                    Barang tidak dapat diganti saat edit. Hapus transaksi ini lalu buat transaksi baru jika perlu pindah barang.
                </div>

                <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Barang</label>
                        <input type="text" value="{{ $transaction->item->code }} - {{ $transaction->item->name }}" disabled
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-gray-500">
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block font-medium text-sm text-gray-700">Jenis Transaksi</label>
                        <select name="type" id="type"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="in" {{ old('type', $transaction->type) == 'in' ? 'selected' : '' }}>Barang Masuk</option>
                            <option value="out" {{ old('type', $transaction->type) == 'out' ? 'selected' : '' }}>Barang Keluar</option>
                        </select>
                        @error('type')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="quantity" class="block font-medium text-sm text-gray-700">Jumlah</label>
                        <input type="number" name="quantity" id="quantity"
                            value="{{ old('quantity', $transaction->quantity) }}" min="1"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('quantity')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="transaction_date" class="block font-medium text-sm text-gray-700">Tanggal Transaksi</label>
                        <input type="date" name="transaction_date" id="transaction_date"
                            value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('transaction_date')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="note" class="block font-medium text-sm text-gray-700">Catatan (opsional)</label>
                        <textarea name="note" id="note" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('note', $transaction->note) }}</textarea>
                        @error('note')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Update
                        </button>
                        <a href="{{ route('transactions.index') }}" class="text-gray-600 hover:underline">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
