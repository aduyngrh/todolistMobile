<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-amber-600">Ruang Daily</p>
                <h2 class="mt-1 text-2xl font-black text-gray-900 dark:text-white">Catatan Daily</h2>
            </div>
            <button type="button" id="open-note-form"
                class="rounded-xl bg-amber-600 px-4 py-2 text-center text-sm font-bold text-white hover:bg-amber-700">+
                Catatan Daily</button>
        </div>
    </x-slot>

    <div class="min-h-screen bg-amber-50/60 py-8 dark:bg-gray-950 sm:py-12">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div id="note-modal"
                class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
                <form id="note-form" method="POST" action="{{ route('daily-notes.store') }}"
                    class="w-full max-w-2xl rounded-2xl border border-amber-200 bg-[#fffdf5] p-5 shadow-2xl dark:border-gray-800 dark:bg-gray-900">
                    @csrf
                    <input type="hidden" id="note-method" name="_method" value="POST">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 id="note-modal-title" class="text-lg font-black text-gray-900 dark:text-white">Catatan Daily
                        </h3>
                        <button type="button" id="close-note-modal"
                            class="rounded-xl px-3 py-1 text-2xl text-gray-400 hover:bg-amber-100 hover:text-gray-700 dark:hover:bg-gray-800"
                            aria-label="Tutup modal">×</button>
                    </div>
                    <label for="note-date"
                        class="mb-1 block text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">Tanggal
                        catatan</label>
                    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <input id="note-date" type="date" name="note_date" value="{{ $date }}" required
                                class="w-full rounded-xl border border-amber-200 bg-white px-3 py-2.5 text-sm text-gray-800 focus:border-amber-500 focus:ring-amber-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <input id="note-title" name="title" maxlength="255" placeholder="Judul catatan (opsional)"
                        class="mb-3 w-full border-0 border-b border-amber-200 bg-transparent px-1 py-2 text-lg font-bold text-gray-800 placeholder-amber-300 focus:border-amber-500 focus:ring-0 dark:border-gray-700 dark:bg-transparent dark:text-white">
                    <label for="note-content" class="sr-only">Isi catatan</label>
                    <textarea id="note-content" name="content" required maxlength="10000" rows="8"
                        placeholder="Tulis catatan hari ini..."
                        class="w-full resize-y border-0 bg-transparent px-1 py-2 text-sm leading-7 text-gray-700 placeholder-amber-300 focus:ring-0 dark:bg-transparent dark:text-gray-200"></textarea>
                    <div class="mt-4 flex justify-end gap-2">
                        <button type="button" id="cancel-note-modal"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-bold text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Batal</button>
                        <button id="note-submit" type="submit"
                            class="rounded-xl bg-amber-600 px-4 py-2 text-sm font-bold text-white hover:bg-amber-700">Simpan
                            catatan</button>
                    </div>
                </form>
            </div>

            <form id="note-search-form" method="GET" action="{{ route('daily-notes.index') }}"
                class="grid grid-cols-1 gap-3 rounded-2xl border border-amber-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:grid-cols-2 lg:grid-cols-3">
                <label class="sm:col-span-2 lg:col-span-3">
                    <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">Cari catatan</span>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul atau isi catatan..."
                        class="w-full rounded-xl border-amber-200 bg-amber-50/50 px-3 py-2.5 text-sm focus:border-amber-500 focus:ring-amber-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </label>
                <label>
                    <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">Dari tanggal</span>
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full rounded-xl border-amber-200 bg-amber-50/50 px-3 py-2.5 text-sm focus:border-amber-500 focus:ring-amber-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </label>
                <label>
                    <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">Sampai tanggal</span>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        class="w-full rounded-xl border-amber-200 bg-amber-50/50 px-3 py-2.5 text-sm focus:border-amber-500 focus:ring-amber-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </label>
                <div class="flex items-end gap-2">
                    <button type="submit" class="rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-amber-700">Terapkan</button>
                    <a href="{{ route('daily-notes.index') }}"
                        class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-bold text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Reset</a>
                </div>
            </form>

            <p id="note-search-status" role="status" class="sr-only"></p>
            <div id="note-search-results">
                <div class="grid grid-cols-1 items-start gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($notes as $note)
                        <article
                            class="relative flex h-fit max-h-[28rem] w-full flex-col overflow-hidden rounded-xl border border-amber-200 bg-[#fffdf5] p-5 shadow-md dark:border-gray-800 dark:bg-gray-900">
                        <div class="absolute inset-x-0 top-0 h-1 bg-amber-400"></div>
                        <h3 class="pr-6 text-lg font-black text-gray-800 dark:text-white">
                            {{ $note->title ?: 'Catatan harian' }}</h3>
                            <p class="mt-3 max-h-56 overflow-y-auto whitespace-pre-line pr-2 text-sm leading-7 text-gray-700 dark:text-gray-300">
                            {{ $note->content }}</p>
                        <div
                            class="mt-5 flex items-center justify-between gap-3 border-t border-amber-100 pt-3 text-xs text-gray-400 dark:border-gray-800">
                            <span class="whitespace-nowrap">{{ $note->note_date->format('d M Y') }}</span>
                            <div class="flex shrink-0 items-center gap-3">
                                <button type="button" class="edit-note font-bold text-amber-600 hover:text-amber-800"
                                    data-id="{{ $note->id }}" data-date="{{ $note->note_date->format('Y-m-d') }}"
                                    data-title="{{ $note->title }}" data-content="{{ $note->content }}">Edit</button>
                                <form method="POST" action="{{ route('daily-notes.destroy', $note) }}">@csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="font-bold text-rose-500 hover:text-rose-700">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div
                        class="col-span-full w-full rounded-2xl border-2 border-dashed border-amber-300 bg-white/60 p-12 text-center text-sm font-semibold text-amber-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                        @if(request()->hasAny(['search', 'from_date', 'to_date']))
                            Tidak ada catatan yang cocok dengan pencarian atau rentang tanggal tersebut.
                        @else
                            Belum ada catatan.
                        @endif
                    </div>
                @endforelse
                </div>
                @if($notes->hasPages())
                    <div class="mt-6 rounded-2xl border border-amber-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                        {{ $notes->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script>
        const noteModal = document.getElementById('note-modal');
        const noteForm = document.getElementById('note-form');
        const closeNoteModal = () => {
            noteModal.classList.add('hidden');
            noteModal.classList.remove('flex');
        };
        const createNoteUrl = noteForm.action;
        const draftKey = 'daily-note-draft-{{ auth()->id() }}';
        const draftFields = ['note_date', 'title', 'content'];
        const defaultNoteDate = noteForm.elements.note_date.defaultValue;
        const isNewNote = () => document.getElementById('note-method').value === 'POST';
        try {
            @if(session('note_created'))
                localStorage.removeItem(draftKey);
            @endif
        } catch { /* Storage may be unavailable. */ }

        noteForm.addEventListener('input', () => {
            if (!isNewNote()) return;
            const draft = Object.fromEntries(draftFields.map(field => [field, noteForm.elements[field].value]));
            try {
                if (draft.title.trim() || draft.content.trim()) localStorage.setItem(draftKey, JSON.stringify(draft));
                else localStorage.removeItem(draftKey);
            } catch { /* Keep the form usable without browser storage. */ }
        });

        document.getElementById('open-note-form').addEventListener('click', () => {
            noteForm.action = createNoteUrl;
            document.getElementById('note-method').value = 'POST';
            document.getElementById('note-modal-title').textContent = 'Catatan Daily';
            document.getElementById('note-submit').textContent = 'Simpan';
            noteForm.elements.note_date.value = defaultNoteDate;
            noteForm.elements.title.value = '';
            noteForm.elements.content.value = '';

            try {
                const draft = JSON.parse(localStorage.getItem(draftKey));
                if (draft && window.confirm('Lanjutkan draf catatan yang tersimpan di browser ini?')) {
                    for (const field of draftFields) {
                        if (typeof draft[field] === 'string') noteForm.elements[field].value = draft[field];
                    }
                }
            } catch { /* Ignore missing or unreadable browser storage. */ }
            noteModal.classList.remove('hidden');
            noteModal.classList.add('flex');
            noteForm.querySelector('input[name="title"]').focus();
        });
        document.getElementById('close-note-modal').addEventListener('click', closeNoteModal);
        document.getElementById('cancel-note-modal').addEventListener('click', closeNoteModal);
        noteModal.addEventListener('click', (event) => {
            if (event.target === noteModal) closeNoteModal();
        });
        const searchForm = document.getElementById('note-search-form');
        const searchInput = searchForm.elements.search;
        const results = document.getElementById('note-search-results');
        const searchStatus = document.getElementById('note-search-status');
        let searchTimer;
        let pendingSearch;

        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            pendingSearch?.abort();
            const controller = new AbortController();
            pendingSearch = controller;
            searchTimer = setTimeout(async () => {
                const url = new URL(searchForm.action);
                for (const [key, value] of new FormData(searchForm)) {
                    if (value.trim()) url.searchParams.set(key, value);
                }
                searchStatus.textContent = 'Mencari catatan…';
                try {
                    const response = await fetch(url, { signal: controller.signal });
                    if (!response.ok || response.redirected) throw new Error('Pencarian gagal');
                    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const nextResults = page.getElementById('note-search-results');
                    if (controller.signal.aborted) return;
                    if (!nextResults) throw new Error('Hasil tidak ditemukan');
                    results.replaceChildren(...nextResults.childNodes);
                    history.replaceState(history.state, '', url);
                    searchStatus.textContent = results.querySelector('article') ? 'Hasil pencarian diperbarui.' : 'Tidak ada catatan yang cocok.';
                } catch (error) {
                    if (!controller.signal.aborted) searchStatus.textContent = 'Pencarian gagal. Coba tombol Terapkan.';
                }
            }, 300);
        });

        results.addEventListener('click', (event) => {
            const button = event.target.closest('.edit-note');
            if (!button) return;
            noteForm.action = `/daily-notes/${button.dataset.id}`;
            document.getElementById('note-method').value = 'PATCH';
            document.getElementById('note-modal-title').textContent = 'Edit Catatan Daily';
            document.getElementById('note-submit').textContent = 'Simpan perubahan';
            document.getElementById('note-date').value = button.dataset.date;
            document.getElementById('note-title').value = button.dataset.title;
            document.getElementById('note-content').value = button.dataset.content;
            noteModal.classList.remove('hidden');
            noteModal.classList.add('flex');
            document.getElementById('note-title').focus();
        });
    </script>
</x-app-layout>
