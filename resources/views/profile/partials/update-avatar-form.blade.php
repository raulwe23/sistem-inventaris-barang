<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Foto Profil
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Unggah foto profil kamu. Format JPG, PNG, atau WEBP, maksimal 2MB.
        </p>
    </header>

    @if (session('status') === 'avatar-updated')
        <p class="mt-2 text-sm text-green-600 font-medium">Foto profil berhasil diperbarui.</p>
    @endif

    <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="mt-6 flex items-center gap-6">
        @csrf

        <img src="{{ Auth::user()->avatarUrl() }}" alt="Avatar"
            class="w-20 h-20 rounded-full object-cover border border-gray-200">

        <div class="flex-1">
            <input type="file" name="avatar" id="avatar" accept="image/*"
                class="block w-full text-sm text-gray-600
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0
                    file:text-sm file:font-medium
                    file:bg-blue-50 file:text-blue-700
                    hover:file:bg-blue-100">
            @error('avatar')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

            <button type="submit" class="mt-3 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                Unggah Foto
            </button>
        </div>
    </form>
</section>
