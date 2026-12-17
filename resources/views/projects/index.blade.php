@extends('layouts.app')

@section('title', 'Projets — TaskFlow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Projets</h1>
            <p class="text-sm text-slate-500">Vue d'ensemble des projets et avancement des tâches</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($projects as $project)
                @php
                    $totalTasks = $project->tasks_count ?? ($project->tasks->count() ?? 0);
                    $doneTasks = $project->done_count ?? ($project->tasks->where('status', 'done')->count() ?? 0);
                    $todoTasks = $project->todo_count ?? ($project->tasks->where('status', 'todo')->count() ?? 0);
                    $inProgressTasks = $project->in_progress_count ?? ($project->tasks->where('status', 'in_progress')->count() ?? 0);
                    $donePercent = $totalTasks > 0 ? (int) round(($doneTasks / $totalTasks) * 100) : 0;
                    $barColor = $donePercent === 100 ? 'bg-emerald-500' : 'bg-violet-600';
                    $badgeColor = $donePercent === 100
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70'
                        : 'bg-violet-50 text-violet-700 border border-violet-200/70';
                @endphp

                <a href="{{ route('projects.show', $project) }}"
                   class="group block bg-white border border-slate-200/90 hover:border-violet-300 rounded-xl p-5 shadow-2xs hover:shadow-sm transition-all">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-base font-semibold text-slate-900 group-hover:text-violet-700 transition-colors leading-snug">
                            {{ $project->name }}
                        </h2>
                        <span class="shrink-0 text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $badgeColor }}">
                            {{ $donePercent }}%
                        </span>
                    </div>

                    @if ($project->description)
                        <p class="mt-2 text-xs text-slate-500 line-clamp-2 leading-relaxed">
                            {{ $project->description }}
                        </p>
                    @endif

                    <div class="mt-4 w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full {{ $barColor }} rounded-full transition-all" style="width: {{ $donePercent }}%"></div>
                    </div>

                    <div class="mt-3 flex items-center justify-between text-[11px] text-slate-500">
                        <span>{{ $todoTasks }} à faire · {{ $inProgressTasks }} en cours · {{ $doneTasks }} terminé</span>
                        <span class="font-medium text-slate-600">{{ $totalTasks }} tâche(s)</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-500">
                    Aucun projet pour le moment. Crée ton premier projet à droite.
                </div>
            @endforelse
        </div>

        <div class="bg-white border border-slate-200/90 rounded-xl p-5 shadow-2xs">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">Nouveau projet</h2>

            <form method="POST" action="{{ route('projects.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-medium text-slate-700 mb-1">Nom du projet</label>
                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="Ex. Refonte portail client"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-violet-600">
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium text-slate-700 mb-1">Description (optionnel)</label>
                    <textarea id="description"
                              name="description"
                              rows="3"
                              placeholder="Objectif du projet ou périmètre..."
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-violet-600">{{ old('description') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-2xs transition cursor-pointer">
                    Créer le projet
                </button>
            </form>
        </div>
    </div>
</div>
@endsection