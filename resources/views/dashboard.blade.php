<x-layout title="Takenlijst">
    @php
        $colorClasses = [
            'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
            'emerald' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
            'amber' => 'bg-amber-100 text-amber-800 ring-amber-200',
            'sky' => 'bg-sky-100 text-sky-700 ring-sky-200',
            'rose' => 'bg-rose-100 text-rose-700 ring-rose-200',
        ];
        $dotClasses = [
            'slate' => 'bg-slate-500',
            'emerald' => 'bg-emerald-500',
            'amber' => 'bg-amber-500',
            'sky' => 'bg-sky-500',
            'rose' => 'bg-rose-500',
        ];
    @endphp

    <div class="flex flex-col gap-8">
        <header class="flex flex-col gap-4 rounded-3xl border border-stone-200/80 bg-white/80 p-6 shadow-sm backdrop-blur sm:p-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="mb-2 text-sm font-semibold uppercase tracking-[0.24em] text-amber-700">Persoonlijk overzicht</p>
                    <h1 class="text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Takenlijst</h1>
                    <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                        Houd je taken bij, orden ze per categorie en zie in één oogopslag wat nog openstaat.
                    </p>
                </div>
                <div class="grid grid-cols-3 gap-3 sm:min-w-[320px]">
                    <div class="rounded-2xl bg-stone-950 px-4 py-3 text-white">
                        <p class="text-xs uppercase tracking-wide text-stone-300">Totaal</p>
                        <p class="mt-1 text-2xl font-semibold">{{ $stats['total'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-amber-100 px-4 py-3 text-amber-900 ring-1 ring-amber-200">
                        <p class="text-xs uppercase tracking-wide text-amber-700">Open</p>
                        <p class="mt-1 text-2xl font-semibold">{{ $stats['open'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-100 px-4 py-3 text-emerald-900 ring-1 ring-emerald-200">
                        <p class="text-xs uppercase tracking-wide text-emerald-700">Klaar</p>
                        <p class="mt-1 text-2xl font-semibold">{{ $stats['completed'] }}</p>
                    </div>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif
        </header>

        <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
            <aside class="flex flex-col gap-6">
                <section class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-stone-950">Categorieën</h2>
                            <p class="mt-1 text-sm text-stone-500">Groepeer je taken op een eenvoudige manier.</p>
                        </div>
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-stone-500 underline decoration-stone-300 underline-offset-4 hover:text-stone-800">Reset</a>
                    </div>

                    <div class="mt-5 flex flex-col gap-2">
                        <a href="{{ route('dashboard', array_filter(['status' => $status !== 'all' ? $status : null])) }}"
                           class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium ring-1 transition {{ $selectedCategoryId ? 'bg-stone-50 text-stone-700 ring-stone-200 hover:bg-stone-100' : 'bg-stone-900 text-white ring-stone-900' }}">
                            <span>Alle categorieën</span>
                            <span class="rounded-full px-2 py-0.5 text-xs {{ $selectedCategoryId ? 'bg-white text-stone-500 ring-1 ring-stone-200' : 'bg-white/15 text-white' }}">{{ $stats['total'] }}</span>
                        </a>

                        @forelse ($categories as $category)
                            <a href="{{ route('dashboard', array_filter(['category' => $category->id, 'status' => $status !== 'all' ? $status : null])) }}"
                               class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm ring-1 transition {{ $selectedCategoryId === $category->id ? 'bg-amber-50 text-stone-900 ring-amber-200' : 'bg-white text-stone-700 ring-stone-200 hover:bg-stone-50' }}">
                                <span class="flex items-center gap-3">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $dotClasses[$category->color] ?? $dotClasses['slate'] }}"></span>
                                    <span class="font-medium">{{ $category->name }}</span>
                                </span>
                                <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-500">{{ $category->completed_tasks_count }}/{{ $category->tasks_count }}</span>
                            </a>
                        @empty
                            <p class="rounded-2xl bg-stone-50 px-4 py-3 text-sm text-stone-500 ring-1 ring-stone-200">Nog geen categorieën. Voeg er hieronder een toe.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-stone-950">Nieuwe categorie</h2>
                    <p class="mt-1 text-sm text-stone-500">Bijvoorbeeld Werk, Thuis of Studie.</p>

                    <form action="{{ route('categories.store') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label for="category-name" class="mb-1.5 block text-sm font-medium text-stone-700">Naam</label>
                            <input id="category-name" name="name" type="text" value="{{ old('name') }}" maxlength="50" required
                                   class="w-full rounded-2xl border-stone-300 bg-stone-50 px-4 py-3 text-sm text-stone-900 outline-none ring-0 transition placeholder:text-stone-400 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100"
                                   placeholder="Bijv. Werk">
                            @error('name')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category-color" class="mb-1.5 block text-sm font-medium text-stone-700">Kleur</label>
                            <select id="category-color" name="color"
                                    class="w-full rounded-2xl border-stone-300 bg-stone-50 px-4 py-3 text-sm text-stone-900 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                                @foreach (['slate' => 'Leisteen', 'emerald' => 'Groen', 'amber' => 'Amber', 'sky' => 'Blauw', 'rose' => 'Roze'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('color', 'slate') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('color')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-stone-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-stone-800">
                            Categorie toevoegen
                        </button>
                    </form>
                </section>
            </aside>

            <main class="flex flex-col gap-6">
                <section class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-stone-950">Nieuwe taak</h2>
                            <p class="mt-1 text-sm text-stone-500">Voeg snel iets toe dat je niet wilt vergeten.</p>
                        </div>
                    </div>

                    <form action="{{ route('tasks.store') }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-2">
                        @csrf
                        <input type="hidden" name="return_status" value="{{ $status !== 'all' ? $status : '' }}">
                        <div class="md:col-span-2">
                            <label for="task-title" class="mb-1.5 block text-sm font-medium text-stone-700">Titel</label>
                            <input id="task-title" name="title" type="text" value="{{ old('title') }}" maxlength="120" required
                                   class="w-full rounded-2xl border-stone-300 bg-stone-50 px-4 py-3 text-sm text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100"
                                   placeholder="Wat moet er gebeuren?">
                            @error('title')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="task-category" class="mb-1.5 block text-sm font-medium text-stone-700">Categorie</label>
                            <select id="task-category" name="category_id"
                                    class="w-full rounded-2xl border-stone-300 bg-stone-50 px-4 py-3 text-sm text-stone-900 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                                <option value="">Geen categorie</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $selectedCategoryId) === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="task-due-date" class="mb-1.5 block text-sm font-medium text-stone-700">Deadline (optioneel)</label>
                            <input id="task-due-date" name="due_date" type="date" value="{{ old('due_date') }}"
                                   class="w-full rounded-2xl border-stone-300 bg-stone-50 px-4 py-3 text-sm text-stone-900 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                            @error('due_date')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="task-notes" class="mb-1.5 block text-sm font-medium text-stone-700">Notitie (optioneel)</label>
                            <textarea id="task-notes" name="notes" rows="3" maxlength="1000"
                                      class="w-full rounded-2xl border-stone-300 bg-stone-50 px-4 py-3 text-sm text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100"
                                      placeholder="Extra details...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2 flex items-center justify-between gap-4">
                            <p class="text-sm text-stone-500">Tip: laat categorie leeg voor een losse taak.</p>
                            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-amber-500 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-amber-400">
                                Taak toevoegen
                            </button>
                        </div>
                    </form>
                </section>

                <section class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 border-b border-stone-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-stone-950">Overzicht</h2>
                            <p class="mt-1 text-sm text-stone-500">
                                {{ $tasks->count() }} {{ $tasks->count() === 1 ? 'taak' : 'taken' }} in dit overzicht.
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach (['all' => 'Alles', 'open' => 'Open', 'done' => 'Afgerond'] as $value => $label)
                                <a href="{{ route('dashboard', array_filter(['category' => $selectedCategoryId, 'status' => $value !== 'all' ? $value : null])) }}"
                                   class="rounded-full px-4 py-2 text-sm font-medium ring-1 transition {{ $status === $value ? 'bg-stone-900 text-white ring-stone-900' : 'bg-stone-50 text-stone-600 ring-stone-200 hover:bg-stone-100' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($tasks as $task)
                            <article class="rounded-2xl border border-stone-200 px-4 py-4 transition hover:border-stone-300 hover:bg-stone-50/70">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="flex items-start gap-3">
                                        <form action="{{ route('tasks.update', $task) }}" method="POST" class="pt-0.5">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="return_category" value="{{ $selectedCategoryId }}">
                                            <input type="hidden" name="return_status" value="{{ $status !== 'all' ? $status : '' }}">
                                            <input type="hidden" name="is_completed" value="0">
                                            <input type="checkbox" name="is_completed" value="1" onchange="this.form.submit()" @checked($task->is_completed)
                                                   class="h-5 w-5 rounded-md border-stone-300 text-amber-500 focus:ring-amber-400"
                                                   aria-label="Markeer taak als afgerond">
                                        </form>
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="text-base font-semibold {{ $task->is_completed ? 'text-stone-400 line-through decoration-stone-300' : 'text-stone-900' }}">
                                                    {{ $task->title }}
                                                </h3>
                                                @if ($task->category)
                                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $colorClasses[$task->category->color] ?? $colorClasses['slate'] }}">
                                                        <span class="h-1.5 w-1.5 rounded-full {{ $dotClasses[$task->category->color] ?? $dotClasses['slate'] }}"></span>
                                                        {{ $task->category->name }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-500 ring-1 ring-stone-200">Geen categorie</span>
                                                @endif
                                                @if ($task->is_completed)
                                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">Afgerond</span>
                                                @endif
                                            </div>

                                            @if ($task->notes)
                                                <p class="mt-2 text-sm leading-6 text-stone-600">{{ $task->notes }}</p>
                                            @endif

                                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-stone-500">
                                                <span>Aangemaakt {{ $task->created_at->translatedFormat('d M Y') }}</span>
                                                @if ($task->due_date)
                                                    <span class="{{ ! $task->is_completed && $task->due_date->isPast() ? 'font-medium text-rose-600' : '' }}">
                                                        Deadline {{ $task->due_date->translatedFormat('d M Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="sm:pl-4">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex rounded-xl px-3 py-2 text-sm font-medium text-stone-500 transition hover:bg-rose-50 hover:text-rose-700">
                                            Verwijderen
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-stone-300 bg-stone-50 px-6 py-10 text-center">
                                <p class="text-base font-medium text-stone-800">Geen taken gevonden</p>
                                <p class="mt-2 text-sm text-stone-500">Voeg een nieuwe taak toe of kies een andere filter.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-layout>
