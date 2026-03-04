@extends('layouts.app')

@section('title', 'Journal d\'audit')

@section('content')
<div class="py-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-xl font-black text-ceeac-blue-dark">Journal d'audit</h1>
            <p class="text-sm text-gray-400 mt-0.5">Traçabilité complète de toutes les actions</p>
        </div>
        <span class="text-xs bg-ceeac-blue-pale text-ceeac-blue px-3 py-1 rounded-full font-medium">
            M08 — Audit &amp; Traçabilité
        </span>
    </div>

    {{-- KPI --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        @php
        $kpiItems = [
            ['label' => 'Entrées totales',    'value' => number_format($kpi['total']),   'color' => 'text-ceeac-blue'],
            ['label' => "Aujourd'hui",         'value' => $kpi['today'],                  'color' => 'text-ceeac-green'],
            ['label' => 'Cette semaine',       'value' => $kpi['semaine'],                'color' => 'text-yellow-600'],
            ['label' => 'Utilisateurs actifs', 'value' => $kpi['users'],                  'color' => 'text-ceeac-blue-dark'],
        ];
        @endphp
        @foreach ($kpiItems as $k)
        <div class="card-ceeac text-center py-4">
            <p class="text-2xl font-black {{ $k['color'] }}">{{ $k['value'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $k['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Filtres --}}
    <div class="card-ceeac mb-5">
        <form method="GET" action="{{ route('app.audit.index') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-40">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Recherche</label>
                <input type="text" name="recherche" value="{{ request('recherche') }}"
                       placeholder="Description, entité…"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="w-40">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Action</label>
                <select name="action" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    <option value="">Toutes</option>
                    @foreach ($types_actions as $a)
                    <option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-44">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Utilisateur</label>
                <select name="user_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    <option value="">Tous</option>
                    @foreach ($utilisateurs as $u)
                    <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-36">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Entité</label>
                <select name="model_type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    <option value="">Toutes</option>
                    @foreach ($types_modeles as $m)
                    <option value="{{ $m }}" @selected(request('model_type') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-36">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Du</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="w-36">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Au</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-ceeac-primary text-sm px-4 py-2">Filtrer</button>
                @if (request()->hasAny(['recherche','action','user_id','model_type','date_from','date_to']))
                <a href="{{ route('app.audit.index') }}" class="btn-ceeac-outline text-sm px-4 py-2">Réinit.</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table des logs --}}
    <div class="card-ceeac overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" role="grid" aria-label="Journal d'audit">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-left">
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Horodatage</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Utilisateur</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Action</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Entité</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide hidden lg:table-cell">Description</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide hidden xl:table-cell">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($logs as $log)
                    @php
                        $actionColor = match(true) {
                            str_contains($log->action, 'delete') || str_contains($log->action, 'reject') => 'bg-red-50 text-ceeac-red',
                            str_contains($log->action, 'create') || str_contains($log->action, 'upload') => 'bg-green-50 text-ceeac-green',
                            str_contains($log->action, 'validate') || $log->action === 'valider'          => 'bg-ceeac-blue-pale text-ceeac-blue',
                            str_contains($log->action, 'update') || str_contains($log->action, 'avancement') => 'bg-yellow-50 text-yellow-700',
                            default => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs text-gray-500 whitespace-nowrap">
                            {{ $log->created_at?->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-semibold text-gray-800 text-xs">{{ $log->user?->name ?? 'Système' }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $actionColor }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">
                            @if ($log->model_type)
                            <span class="font-medium text-gray-700">{{ class_basename($log->model_type) }}</span>
                            @if ($log->model_id) <span class="text-gray-400">#{{ $log->model_id }}</span> @endif
                            @else
                            <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-600 max-w-sm hidden lg:table-cell">
                            <span class="line-clamp-2">{{ $log->description ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-400 hidden xl:table-cell whitespace-nowrap">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-400">
                            Aucune entrée d'audit trouvée pour ces critères.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
        @endif
    </div>

    {{-- Note de bas de page --}}
    <p class="text-xs text-gray-400 mt-4 text-center">
        Journal immuable — aucune entrée ne peut être modifiée ou supprimée. {{ $logs->total() }} entrées au total.
    </p>

</div>
</div>
@endsection
