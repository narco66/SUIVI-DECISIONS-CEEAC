@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')
<div class="py-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4">
        <a href="{{ route('app.admin.index') }}" class="hover:text-ceeac-blue">Administration</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">Utilisateurs</span>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-black text-ceeac-blue-dark">Utilisateurs & Rôles</h1>
        <span class="text-sm text-gray-500">{{ $utilisateurs->total() }} comptes</span>
    </div>

    <div class="card-ceeac overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ceeac-silver border-b border-gray-100">
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Nom</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase hidden md:table-cell">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Rôle</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase hidden lg:table-cell">Direction</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-ceeac-blue-dark uppercase">Modifier</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($utilisateurs as $user)
                    <tr class="hover:bg-gray-50 group">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="h-7 w-7 rounded-full bg-ceeac-blue-pale flex items-center justify-center text-ceeac-blue text-xs font-bold flex-shrink-0" aria-hidden="true">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <span class="font-semibold text-gray-800">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-500 hidden md:table-cell text-xs">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            @if ($user->roles->isNotEmpty())
                            <span class="px-2 py-0.5 bg-ceeac-blue-pale text-ceeac-blue rounded-full text-xs font-semibold">
                                {{ $user->roles->first()->name }}
                            </span>
                            @else
                            <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-xs text-gray-600">{{ $user->direction->code ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($user->actif ?? true)
                            <span class="px-2 py-0.5 bg-ceeac-green-pale text-ceeac-green rounded-full text-xs">Actif</span>
                            @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full text-xs">Inactif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open"
                                        class="px-2.5 py-1 text-xs text-ceeac-blue bg-ceeac-blue-pale rounded-lg hover:bg-ceeac-blue hover:text-white transition-colors opacity-0 group-hover:opacity-100"
                                        aria-label="Modifier {{ $user->name }}">
                                    Modifier
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak
                                     class="absolute right-0 top-8 w-72 bg-white rounded-xl shadow-xl border border-gray-100 p-4 z-10">
                                    <p class="text-sm font-bold text-gray-800 mb-3">{{ $user->name }}</p>
                                    <form action="{{ route('app.admin.utilisateurs.update', $user) }}" method="POST" class="space-y-3">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label class="text-xs text-gray-500 block mb-1">Rôle</label>
                                            <select name="role" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                                                @foreach ($roles as $role)
                                                <option value="{{ $role->name }}" {{ $user->roles->first()?->name === $role->name ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="text-xs text-gray-500 block mb-1">Direction</label>
                                            <select name="direction_id" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                                                <option value="">— Aucune —</option>
                                                @foreach ($directions as $dir)
                                                <option value="{{ $dir->id }}" {{ $user->direction_id == $dir->id ? 'selected' : '' }}>
                                                    {{ $dir->code }} — {{ $dir->libelle }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <input type="checkbox" name="actif" id="actif_{{ $user->id }}"
                                                   value="1" {{ ($user->actif ?? true) ? 'checked' : '' }}
                                                   class="accent-ceeac-blue">
                                            <label for="actif_{{ $user->id }}" class="text-xs text-gray-600">Compte actif</label>
                                        </div>
                                        <button type="submit"
                                                class="w-full py-2 bg-ceeac-blue text-white rounded-lg text-sm font-semibold hover:bg-ceeac-blue-dark transition-colors">
                                            Enregistrer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($utilisateurs->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $utilisateurs->links() }}
        </div>
        @endif
    </div>

</div>
</div>
@endsection
