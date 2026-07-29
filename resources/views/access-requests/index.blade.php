<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Permintaan Akses
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <p class="text-sm text-gray-500">
                        @if (Auth::user()->isAdmin())
                            Daftar semua permintaan akses dari staff.
                        @else
                            Riwayat permintaan akses yang kamu ajukan.
                        @endif
                    </p>

                    @unless (Auth::user()->isAdmin())
                        <a href="{{ route('access-requests.create') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Ajukan Permintaan
                        </a>
                    @endunless
                </div>

                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                @if (Auth::user()->isAdmin())
                                    <th class="p-3">Staff</th>
                                @endif
                                <th class="p-3">Fitur Diminta</th>
                                <th class="p-3">Alasan</th>
                                <th class="p-3 text-center">Status</th>
                                <th class="p-3">Catatan Admin</th>
                                <th class="p-3">Tanggal</th>
                                @if (Auth::user()->isAdmin())
                                    <th class="p-3 text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($requests as $req)
                                <tr class="hover:bg-gray-50 transition align-top">
                                    @if (Auth::user()->isAdmin())
                                        <td class="p-3 font-medium text-gray-800">{{ $req->user->name }}</td>
                                    @endif
                                    <td class="p-3 text-gray-700">{{ $req->permission_key }}</td>
                                    <td class="p-3 text-gray-500 max-w-xs">{{ $req->message ?: '-' }}</td>
                                    <td class="p-3 text-center">
                                        @if ($req->isPending())
                                            <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-semibold">Menunggu</span>
                                        @elseif ($req->isApproved())
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Disetujui</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-gray-500 max-w-xs">{{ $req->admin_note ?: '-' }}</td>
                                    <td class="p-3 text-gray-400 text-xs">{{ $req->created_at->format('d M Y H:i') }}</td>
                                    @if (Auth::user()->isAdmin())
                                        <td class="p-3">
                                            @if ($req->isPending())
                                                <div class="flex flex-col gap-2 items-center">
                                                    <form action="{{ route('access-requests.approve', $req) }}" method="POST" class="w-full">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="w-full px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('access-requests.reject', $req) }}" method="POST" class="w-full">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="w-full px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-lg hover:bg-red-700 transition">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-gray-400">Sudah diproses</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-gray-400">
                                        Belum ada permintaan akses.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $requests->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
