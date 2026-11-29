{{--
    Daftar riwayat chat untuk sidebar.
    Di-render ulang oleh ChatController::getHistories() agar sidebar
    ter-update tanpa reload halaman. Markup harus konsisten dengan
    resources/views/partials/sidebar.blade.php.
--}}
@forelse($histories as $history)
    <div class="relative group">
        <button class="w-full text-left p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors"
            onclick="loadChat({{ $history->id }})">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-[#24b0ba] dark:bg-[#24b0ba]/80 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0 sidebar-text">
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $history->title }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">
                        {{ optional($history->last_interaction)->diffForHumans() }}
                    </p>
                </div>
            </div>
        </button>
        <button onclick="showDeleteChatModal({{ $history->id }})"
            class="absolute right-2 top-1/2 -translate-y-1/2 p-2 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20 text-red-500 dark:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </div>
@empty
    <p class="text-sm text-gray-400 dark:text-gray-500 px-3">Belum ada riwayat chat.</p>
@endforelse
