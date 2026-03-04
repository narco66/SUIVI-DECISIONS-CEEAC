@extends('layouts.app')

@section('title', 'Gestion des documents')

@section('content')
<div class="py-6">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-xl font-black text-ceeac-blue-dark">Gestion documentaire</h1>
            <p class="text-sm text-gray-400 mt-0.5">Documents justificatifs sécurisés hors webroot</p>
        </div>
        <span class="text-xs bg-ceeac-blue-pale text-ceeac-blue px-3 py-1 rounded-full font-medium self-start">
            M06 — GED Sécurisée
        </span>
    </div>

    {{-- Filtres --}}
    <div class="card-ceeac mb-5">
        <form method="GET" action="{{ route('app.documents.index') }}" class="flex flex-wrap gap-3 items-end">
            <div class="w-44">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Catégorie</label>
                <select name="categorie" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    <option value="">Toutes</option>
                    @foreach ($categories as $key => $label)
                    <option value="{{ $key }}" @selected(request('categorie') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2 pb-0.5">
                <input type="checkbox" name="confidentiel_only" id="conf_only" value="1"
                       @checked(request()->boolean('confidentiel_only'))
                       class="rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                <label for="conf_only" class="text-sm text-gray-600">Confidentiels seulement</label>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-ceeac-primary text-sm px-4 py-2">Filtrer</button>
                @if (request()->hasAny(['categorie','confidentiel_only']))
                <a href="{{ route('app.documents.index') }}" class="btn-ceeac-outline text-sm px-4 py-2">Réinit.</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Liste documents --}}
    @if ($documents->isEmpty())
    <div class="card-ceeac text-center py-12">
        <svg class="h-12 w-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="text-gray-400 text-sm">Aucun document trouvé.</p>
        <p class="text-gray-300 text-xs mt-1">Les documents s'ajoutent depuis la page d'une décision.</p>
    </div>
    @else
    <div class="card-ceeac overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" role="grid" aria-label="Liste des documents">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-left">
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Document</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide hidden md:table-cell">Décision</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Catégorie</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide hidden lg:table-cell">Taille</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide hidden lg:table-cell">Ajouté par</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide hidden xl:table-cell">Date</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($documents as $doc)
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg bg-ceeac-blue-pale flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                    @php
                                    $ext = pathinfo($doc->fichier_nom_original ?? '', PATHINFO_EXTENSION);
                                    $icon = match(strtolower($ext)) {
                                        'pdf'                  => '📄',
                                        'doc', 'docx', 'odt'  => '📝',
                                        'xls', 'xlsx', 'ods'  => '📊',
                                        'ppt', 'pptx', 'odp'  => '📋',
                                        'jpg', 'jpeg', 'png'  => '🖼️',
                                        'zip'                  => '📦',
                                        default                => '📁',
                                    };
                                    @endphp
                                    <span class="text-base">{{ $icon }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm">{{ $doc->titre }}</p>
                                    <p class="text-xs text-gray-400 font-mono">{{ $doc->fichier_nom_original }} · v{{ $doc->version }}</p>
                                </div>
                            </div>
                            @if ($doc->confidentiel)
                            <span class="ml-12 inline-flex items-center gap-1 text-xs text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded">
                                🔒 Confidentiel
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            @if ($doc->decision)
                            <a href="{{ route('app.decisions.show', $doc->decision) }}"
                               class="text-xs font-mono text-ceeac-blue hover:text-ceeac-blue-dark transition-colors">
                                {{ $doc->decision->numero_reference }}
                            </a>
                            @else
                            <span class="text-gray-300 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-xs bg-ceeac-blue-pale text-ceeac-blue px-2 py-0.5 rounded font-medium">
                                {{ \App\Http\Controllers\App\DocumentController::CATEGORIES[$doc->categorie] ?? $doc->categorie }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500 hidden lg:table-cell">{{ $doc->taille_formatee }}</td>
                        <td class="px-4 py-3 text-xs text-gray-500 hidden lg:table-cell">{{ $doc->uploadePar?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-gray-400 hidden xl:table-cell whitespace-nowrap">
                            {{ $doc->created_at?->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ $doc->urlTelechargement() }}"
                                   class="text-ceeac-blue hover:text-ceeac-blue-dark text-xs font-semibold"
                                   aria-label="Télécharger {{ $doc->titre }}">
                                    Télécharger
                                </a>
                                @can('update', $doc->decision)
                                <form method="POST" action="{{ route('app.documents.destroy', $doc) }}"
                                      onsubmit="return confirm('Supprimer ce document ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="text-xs text-ceeac-red hover:text-red-800 font-semibold"
                                            aria-label="Supprimer {{ $doc->titre }}">
                                        Supprimer
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($documents->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $documents->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
</div>
@endsection
