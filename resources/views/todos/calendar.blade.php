<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Perencanaan</p>
                <h2 class="mt-1 text-2xl font-black text-gray-900 dark:text-white">Calendar View</h2>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8 transition-colors dark:bg-gray-950 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-5 flex items-center justify-between rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <a href="{{ route('todos.calendar', ['month' => $monthDate->copy()->subMonth()->format('Y-m')]) }}" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800" aria-label="Bulan sebelumnya">←</a>
                <h3 class="text-lg font-black text-gray-900 dark:text-white">{{ $monthDate->translatedFormat('F Y') }}</h3>
                <a href="{{ route('todos.calendar', ['month' => $monthDate->copy()->addMonth()->format('Y-m')]) }}" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800" aria-label="Bulan berikutnya">→</a>
            </div>

            <div class="grid grid-cols-7 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $day)
                    <div class="border-b border-gray-200 bg-gray-50 p-2 text-center text-xs font-bold text-gray-500 dark:border-gray-800 dark:bg-gray-800">{{ $day }}</div>
                @endforeach
                @for($blank = 1; $blank < $monthDate->isoWeekday(); $blank++)
                    <div class="min-h-28 border-b border-r border-gray-100 bg-gray-50/50 dark:border-gray-800 dark:bg-gray-950/30"></div>
                @endfor
                @for($day = 1; $day <= $monthDate->daysInMonth; $day++)
                    @php
                        $date = $monthDate->copy()->day($day);
                        $dayTodos = $todos->get($date->toDateString(), collect());
                        $plannerUrl = route('todos.planner', ['date' => $date->toDateString()]);
                    @endphp
                    <div class="min-w-0 border-b border-r border-gray-100 p-0.5 dark:border-gray-800 sm:p-2">
                        <a href="{{ $plannerUrl }}" aria-label="Buka planner {{ $date->translatedFormat('d F Y') }}" class="inline-flex h-8 w-full items-center justify-center rounded-lg text-xs font-bold {{ $date->isToday() ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800' }}">{{ $day }}</a>
                        <div class="mt-2 space-y-1">
                            @foreach($dayTodos->take(2) as $todo)
                                <a href="{{ $plannerUrl }}" class="block truncate rounded-lg px-2 py-1 text-[11px] font-semibold {{ $todo->completed ? 'bg-emerald-100 text-emerald-700 line-through' : ($todo->priority === 'High' ? 'bg-rose-100 text-rose-700' : 'bg-indigo-100 text-indigo-700') }}" title="{{ $todo->title }}">{{ $todo->title }}</a>
                            @endforeach
                            @if($dayTodos->count() > 2)
                                <a href="{{ $plannerUrl }}" aria-label="{{ $dayTodos->count() - 2 }} tugas lainnya" class="block text-center text-xs font-bold text-indigo-700 dark:text-indigo-300">+{{ $dayTodos->count() - 2 }}<span class="hidden lg:inline"> tugas lainnya</span></a>
                            @endif
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</x-app-layout>
