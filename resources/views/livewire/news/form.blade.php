<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form wire:submit="save">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <!-- Title -->
                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input type="text" id="title" wire:model="title"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('title') border-red-300 @enderror">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="news_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" id="news_date" wire:model="news_date"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('news_date') border-red-300 @enderror">
                    @error('news_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Sender -->
                <div>
                    <label for="sender" class="block text-sm font-medium text-gray-700 mb-1">Pengirim</label>
                    <input type="text" id="sender" wire:model="sender"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('sender') border-red-300 @enderror">
                    @error('sender') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Content -->
                <div class="sm:col-span-2">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi Berita</label>
                    <textarea id="content" wire:model="content" rows="5"
                              class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('content') border-red-300 @enderror"></textarea>
                    @error('content') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="is_active"
                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700">Tampilkan Berita</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Buat Berita' }}
                </button>
                <a href="{{ route('news.index') }}" wire:navigate
                   class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 focus:outline-none">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
