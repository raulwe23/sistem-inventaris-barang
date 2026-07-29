<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Izin Staff
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <p class="text-sm text-gray-500 mb-6">
                    Centang fitur yang boleh diakses oleh akun dengan role <strong>Staff</strong>.
                    Akun <strong>Admin</strong> selalu memiliki akses penuh ke semua fitur.
                </p>

                <form method="POST" action="{{ route('permissions.update') }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    @foreach ($permissions as $group => $items)
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-3">{{ $group }}</h3>
                            <div class="space-y-2">
                                @foreach ($items as $permission)
                                    <label class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50 cursor-pointer">
                                        <input type="checkbox"
                                               name="permissions[]"
                                               value="{{ $permission->key }}"
                                               @checked($permission->staff_allowed)
                                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm text-gray-700">{{ $permission->label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="pt-4 border-t border-gray-100">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm transition">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
