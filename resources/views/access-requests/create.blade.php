<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajukan Permintaan Akses
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <p class="text-sm text-gray-500 mb-6">
                    Pilih fitur yang ingin kamu akses, lalu jelaskan alasannya. Admin akan meninjau permintaan ini.
                </p>

                <form action="{{ route('access-requests.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="permission_key" class="block font-medium text-sm text-gray-700">Fitur yang Diminta</label>
                        <select name="permission_key" id="permission_key"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Fitur --</option>
                            @foreach ($permissionOptions as $key => $label)
                                <option value="{{ $key }}" {{ old('permission_key') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('permission_key')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="message" class="block font-medium text-sm text-gray-700">Alasan / Catatan (opsional)</label>
                        <textarea name="message" id="message" rows="4"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                            placeholder="Contoh: Saya butuh akses ini untuk membantu update stok mingguan.">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Kirim Permintaan
                        </button>
                        <a href="{{ route('access-requests.index') }}" class="text-gray-600 hover:underline">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
