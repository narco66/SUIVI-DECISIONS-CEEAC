@extends('layouts.app')

@section('title', 'Instances')

@section('content')
<div class="py-6">
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4">
        <a href="{{ route('app.admin.index') }}" class="hover:text-ceeac-blue">Administration</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">Instances</span>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-black text-ceeac-blue-dark">Instances d'adoption</h1>
        <button onclick="document.getElementById('form-instance').classList.toggle('hidden')"
                class="btn-ceeac-primary text-sm">
            + Nouvelle instance
        </button>
    </div>

    <div id="form-instance" class="hidden card-ceeac mb-6 border-2 border-ceeac-blue/20">
        <form action="{{ route('app.admin.instances.store') }}" method="POST"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-ceeac-red">*</span></label>
                <input type="text" name="code" required placeholder="Ex: SOMMET"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-ceeac-red">*</span></label>
                <input type="text" name="libelle" required placeholder="Intitulé de l'instance"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="flex items-end">
                <button type="submit"
                        class="px-6 py-2 bg-ceeac-blue text-white rounded-lg text-sm font-semibold hover:bg-ceeac-blue-dark transition-colors">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

    <div class="card-ceeac overflow-hidden p-0">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-ceeac-silver border-b border-gray-100">
                    <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Code</th>
                    <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Libellé</th>
                    <th class="px-4 py-3 text-center text-xs font-bold text-ceeac-blue-dark uppercase">Décisions</th>
                    <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($instances as $inst)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-bold text-ceeac-blue">{{ $inst->code }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $inst->libelle }}</td>
                    <td class="px-4 py-3 text-center text-xs font-semibold text-ceeac-blue">{{ $inst->decisions_count ?? 0 }}</td>
                    <td class="px-4 py-3">
                        @if ($inst->actif ?? true)
                        <span class="px-2 py-0.5 bg-ceeac-green-pale text-ceeac-green rounded-full text-xs">Actif</span>
                        @else
                        <span class="px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full text-xs">Inactif</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
</div>
@endsection
