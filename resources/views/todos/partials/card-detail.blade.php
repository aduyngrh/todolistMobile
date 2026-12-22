<dialog id="card-detail" aria-labelledby="card-detail-title" class="m-auto max-h-[85dvh] w-[calc(100%_-_2rem)] max-w-xl overflow-y-auto rounded-3xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/65 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
    <header class="flex items-start justify-between gap-3 bg-gradient-to-br from-indigo-700 to-violet-700 px-5 py-5 text-white sm:px-6">
        <div class="flex min-w-0 flex-col items-start gap-2">
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-100">Detail tugas</p>
            <h2 id="card-detail-title" data-detail="title" class="break-words text-2xl font-extrabold leading-tight [overflow-wrap:anywhere]"></h2>
            <p data-detail="status" class="rounded-full bg-white/15 px-3 py-1 text-xs font-bold ring-1 ring-inset ring-white/30 data-[completed=true]:bg-emerald-200 data-[completed=true]:text-emerald-950"></p>
        </div>
        <form method="dialog" class="shrink-0">
            <button autofocus class="grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-2xl hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" aria-label="Tutup detail">×</button>
        </form>
    </header>

    <div class="flex flex-col gap-5 px-5 py-5 sm:px-6">
        <section class="grid gap-2" aria-labelledby="card-detail-info">
            <h3 id="card-detail-info" class="text-sm font-bold">Informasi tugas</h3>
            <dl class="grid grid-cols-2 gap-2 text-sm">
                <div class="min-w-0 rounded-xl bg-slate-100 p-3 dark:bg-slate-800"><dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Kategori</dt><dd class="break-words font-semibold" data-detail="category"></dd></div>
                <div class="rounded-xl bg-slate-100 p-3 dark:bg-slate-800"><dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Prioritas</dt><dd class="font-semibold" data-detail="priority"></dd></div>
                <div class="min-w-0 rounded-xl bg-indigo-50 p-3 dark:bg-indigo-950"><dt class="text-xs font-medium text-indigo-700 dark:text-indigo-200">Tenggat</dt><dd class="break-words font-semibold" data-detail="dueDate"></dd></div>
                <div class="min-w-0 rounded-xl bg-slate-100 p-3 dark:bg-slate-800"><dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Pengingat</dt><dd class="break-words font-semibold" data-detail="reminderAt"></dd></div>
            </dl>
        </section>
        <section class="grid gap-2" aria-labelledby="card-detail-description">
            <h3 id="card-detail-description" class="text-sm font-bold">Deskripsi</h3>
            <p data-detail="description" class="whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-700 dark:text-slate-200"></p>
        </section>
        <img data-detail-image hidden alt="Gambar kartu tugas" class="max-h-64 w-full rounded-xl bg-slate-100 object-contain dark:bg-slate-800">
    </div>

    <footer class="sticky bottom-0 flex justify-end border-t border-slate-200 bg-white px-5 py-3 dark:border-slate-700 dark:bg-slate-900 sm:px-6">
        <button type="button" data-detail-edit class="inline-flex min-h-[2.75rem] w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 text-sm font-bold text-white hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 sm:w-auto">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15l-1 5z"/></svg>
            Edit Kartu
        </button>
    </footer>
</dialog>
