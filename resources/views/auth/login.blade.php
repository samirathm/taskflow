@extends('layouts.app')

@section('title', 'Connexion — TaskFlow')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12 bg-slate-50">
    <div class="w-full max-w-sm bg-white border border-slate-200 rounded-xl p-6 shadow-xs">
        <div class="flex items-center gap-2.5 mb-6">
            <span class="w-8 h-8 rounded-md bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                TF
            </span>
            <div>
                <h1 class="text-base font-semibold text-slate-900 leading-tight">TaskFlow</h1>
                <p class="text-xs text-slate-500">Suivi de sprint & tâches</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs px-3 py-2 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-slate-700 mb-1">Adresse e-mail</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email', 'samirath@taskflow.local') }}"
                       required
                       autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-indigo-600">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-700 mb-1">Mot de passe</label>
                <input id="password"
                       type="password"
                       name="password"
                       value="password123"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-indigo-600">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-0">
                    <span>Rester connecté</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition cursor-pointer">
                Se connecter
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
            <p class="font-medium text-slate-600">Compte de test :</p>
            <p>Email : <code class="text-slate-700">samirath@taskflow.local</code></p>
            <p>Mot de passe : <code class="text-slate-700">password123</code></p>
        </div>
    </div>
</div>
@endsection