@extends('layouts.app')

@section('title', $project->name . ' — TaskFlow')

@section('extra_nav')
    @php
        $activeTab = request('tab', 'kanban');
    @endphp
    <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'kanban']) }}"
       class="px-3 py-1.5 rounded-md transition {{ $activeTab === 'kanban' ? 'bg-violet-50 text-violet-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
        Tableau Kanban
    </a>
    <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'analytics']) }}"
       class="px-3 py-1.5 rounded-md transition {{ $activeTab === 'analytics' ? 'bg-violet-50 text-violet-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
        Analytique
    </a>
@endsection

@section('content')
@php
    $activeTab = request('tab', 'kanban');
    $tasks = $project->tasks ?? collect();
    $todoTasks = $tasks->where('status', 'todo');
    $inProgressTasks = $tasks->where('status', 'in_progress');
    $doneTasks = $tasks->where('status', 'done');
    $totalCount = $tasks->count();
    $doneCount = $doneTasks->count();
    $progressPercent = $totalCount > 0 ? (int) round(($doneCount / $totalCount) * 100) : 0;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    {{-- En-tête du projet + sélecteur rapide + onglets --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 border-b border-slate-200/90">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">{{ $project->name }}</h1>

                @if (isset($allProjects) && $allProjects->count() > 1)
                    <select aria-label="Changer de projet"
                            onchange="if (this.value) window.location.href = this.value;"
                            class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs text-slate-700 focus:outline-none focus:border-violet-600">
                        @foreach ($allProjects as $item)
                            <option value="{{ route('projects.show', ['project' => $item, 'tab' => $activeTab]) }}"
                                    @selected($item->id === $project->id)>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            @if ($project->description)
                <p class="mt-1 text-sm text-slate-500">{{ $project->description }}</p>
            @endif
        </div>

        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'kanban']) }}"
               class="px-3 py-1.5 rounded-lg border transition {{ $activeTab === 'kanban' ? 'bg-violet-600 text-white border-violet-600 font-medium shadow-2xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                Kanban ({{ $totalCount }})
            </a>
            <a href="{{ route('projects.show', ['project' => $project, 'tab' => 'analytics']) }}"
               class="px-3 py-1.5 rounded-lg border transition {{ $activeTab === 'analytics' ? 'bg-violet-600 text-white border-violet-600 font-medium shadow-2xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                Analytique ({{ $progressPercent }}%)
            </a>
        </div>
    </div>

    @if ($activeTab === 'analytics')
        {{-- Vue analytique --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200/90 border-l-4 border-l-violet-500 rounded-xl p-4 shadow-2xs">
                <p class="text-xs font-medium text-slate-500">Total tâches</p>
                <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $totalCount }}</p>
            </div>
            <div class="bg-white border border-slate-200/90 border-l-4 border-l-slate-400 rounded-xl p-4 shadow-2xs">
                <p class="text-xs font-medium text-slate-500">À faire</p>
                <p class="mt-1 text-2xl font-semibold text-slate-700">{{ $todoTasks->count() }}</p>
            </div>
            <div class="bg-white border border-slate-200/90 border-l-4 border-l-amber-500 rounded-xl p-4 shadow-2xs">
                <p class="text-xs font-medium text-slate-500">En cours</p>
                <p class="mt-1 text-2xl font-semibold text-amber-600">{{ $inProgressTasks->count() }}</p>
            </div>
            <div class="bg-white border border-slate-200/90 border-l-4 border-l-emerald-500 rounded-xl p-4 shadow-2xs">
                <p class="text-xs font-medium text-slate-500">Terminées</p>
                <p class="mt-1 text-2xl font-semibold text-emerald-600">{{ $doneCount }}</p>
            </div>
        </div>

        <div class="mt-6 bg-white border border-slate-200/90 rounded-xl p-5 shadow-2xs">
            <div class="flex items-center justify-between text-xs text-slate-600 mb-2">
                <span class="font-medium">Avancement global du projet</span>
                <span class="font-semibold text-slate-900">{{ $progressPercent }}%</span>
            </div>
            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-violet-600 rounded-full transition-all" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>
    @else
        {{-- Formulaire d'ajout rapide de tâche --}}
        <form method="POST" action="{{ route('tasks.store', $project) }}"
              class="mt-6 bg-white border border-slate-200/90 rounded-xl p-4 shadow-2xs flex flex-col md:flex-row items-stretch md:items-end gap-3">
            @csrf

            <div class="flex-1">
                <label for="title" class="block text-xs font-medium text-slate-700 mb-1">Nouvelle tâche</label>
                <input id="title"
                       type="text"
                       name="title"
                       value="{{ old('title') }}"
                       required
                       placeholder="Ex. Configurer l'authentification ou écrire les tests..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-violet-600">
            </div>

            <div class="w-full md:w-44">
                <label for="status" class="block text-xs font-medium text-slate-700 mb-1">Statut</label>
                <select id="status"
                        name="status"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-violet-600">
                    <option value="todo" @selected(old('status', 'todo') === 'todo')>À faire</option>
                    <option value="in_progress" @selected(old('status') === 'in_progress')>En cours</option>
                    <option value="done" @selected(old('status') === 'done')>Terminé</option>
                </select>
            </div>

            <div class="w-full md:w-40">
                <label for="priority" class="block text-xs font-medium text-slate-700 mb-1">Priorité</label>
                <select id="priority"
                        name="priority"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-violet-600">
                    <option value="low" @selected(old('priority') === 'low')>Basse</option>
                    <option value="medium" @selected(old('priority', 'medium') === 'medium')>Moyenne</option>
                    <option value="high" @selected(old('priority') === 'high')>Haute</option>
                </select>
            </div>

            <button type="submit"
                    class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-2xs transition cursor-pointer shrink-0">
                Ajouter
            </button>
        </form>

        {{-- Colonnes Kanban --}}
        @php
            $columns = [
                [
                    'key' => 'todo',
                    'label' => 'À faire',
                    'items' => $todoTasks,
                    'colBg' => 'bg-slate-100/75 border-slate-200/90',
                    'dot' => 'bg-slate-400',
                    'badge' => 'bg-white text-slate-700 border border-slate-200',
                ],
                [
                    'key' => 'in_progress',
                    'label' => 'En cours',
                    'items' => $inProgressTasks,
                    'colBg' => 'bg-amber-50/45 border-amber-200/70',
                    'dot' => 'bg-amber-500',
                    'badge' => 'bg-amber-100/80 text-amber-800',
                ],
                [
                    'key' => 'done',
                    'label' => 'Terminé',
                    'items' => $doneTasks,
                    'colBg' => 'bg-emerald-50/45 border-emerald-200/70',
                    'dot' => 'bg-emerald-500',
                    'badge' => 'bg-emerald-100/80 text-emerald-800',
                ],
            ];
        @endphp

        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            @foreach ($columns as $col)
                <section class="border rounded-xl p-3.5 {{ $col['colBg'] }}">
                    <div class="flex items-center justify-between mb-3 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $col['dot'] }}"></span>
                            <h2 class="text-sm font-semibold text-slate-800">{{ $col['label'] }}</h2>
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $col['badge'] }}">
                                {{ $col['items']->count() }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($col['items'] as $task)
                            <div class="bg-white border border-slate-200/90 hover:border-slate-300 rounded-lg p-3.5 shadow-2xs transition space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-sm font-medium text-slate-900 leading-snug">
                                        {{ $task->title }}
                                    </p>

                                    @if (!empty($task->priority))
                                        @php
                                            $prioClasses = match ($task->priority) {
                                                'high' => 'bg-rose-50 text-rose-700 border border-rose-200/70',
                                                'low' => 'bg-purple-50 text-purple-700 border border-purple-200/70',
                                                default => 'bg-amber-50 text-amber-700 border border-amber-200/70',
                                            };
                                            $prioLabel = match ($task->priority) {
                                                'high' => 'Haute',
                                                'low' => 'Basse',
                                                default => 'Moyenne',
                                            };
                                        @endphp
                                        <span class="shrink-0 text-[11px] font-medium px-2 py-0.5 rounded-full {{ $prioClasses }}">
                                            {{ $prioLabel }}
                                        </span>
                                    @endif
                                </div>

                                @if (!empty($task->description))
                                    <p class="text-xs text-slate-500 leading-relaxed">{{ $task->description }}</p>
                                @endif

                                <details>
                                    <summary class="text-xs font-medium text-violet-600 hover:text-violet-800 cursor-pointer select-none">
                                        Modifier la tâche
                                    </summary>

                                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="mt-2.5 space-y-2 pt-2.5 border-t border-slate-100">
                                        @csrf
                                        @method('PATCH')

                                        <input type="text"
                                               name="title"
                                               value="{{ old('title', $task->title) }}"
                                               required
                                               class="w-full rounded-md border border-slate-300 px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-violet-600">

                                        <textarea name="description"
                                                  rows="2"
                                                  placeholder="Description (optionnel)"
                                                  class="w-full rounded-md border border-slate-300 px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-violet-600">{{ old('description', $task->description) }}</textarea>

                                        <div class="grid grid-cols-2 gap-2">
                                            <select name="status"
                                                    class="rounded-md border border-slate-300 bg-white px-2 py-1 text-xs text-slate-700 focus:outline-none focus:border-violet-600">
                                                <option value="todo" @selected($task->status === 'todo')>À faire</option>
                                                <option value="in_progress" @selected($task->status === 'in_progress')>En cours</option>
                                                <option value="done" @selected($task->status === 'done')>Terminé</option>
                                            </select>

                                            <select name="priority"
                                                    class="rounded-md border border-slate-300 bg-white px-2 py-1 text-xs text-slate-700 focus:outline-none focus:border-violet-600">
                                                <option value="low" @selected($task->priority === 'low')>Basse</option>
                                                <option value="medium" @selected($task->priority === 'medium')>Moyenne</option>
                                                <option value="high" @selected($task->priority === 'high')>Haute</option>
                                            </select>
                                        </div>

                                        <button type="submit"
                                                class="w-full bg-violet-600 hover:bg-violet-700 text-white text-xs font-medium py-1.5 rounded-md transition cursor-pointer">
                                            Enregistrer
                                        </button>
                                    </form>
                                </details>

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <form method="POST" action="{{ route('tasks.move', $task) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status"
                                                aria-label="Changer le statut"
                                                onchange="this.form.submit()"
                                                class="rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-xs text-slate-700 focus:outline-none focus:border-violet-600">
                                            <option value="todo" @selected($task->status === 'todo')>À faire</option>
                                            <option value="in_progress" @selected($task->status === 'in_progress')>En cours</option>
                                            <option value="done" @selected($task->status === 'done')>Terminé</option>
                                        </select>
                                    </form>

                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                          onsubmit="return confirm('Supprimer cette tâche ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs text-rose-600 hover:text-rose-800 font-medium px-2 py-1 rounded hover:bg-rose-50 transition cursor-pointer">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="border border-dashed border-slate-300 rounded-lg p-6 text-center text-xs text-slate-400">
                                Aucune tâche dans cette colonne
                            </div>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</div>
@endsection