<x-guest-layout>
    <x-slot name="title">Connexion</x-slot>

    <div class="mb-6">
        <h1 class="text-xl font-black text-ceeac-blue-dark">Connexion</h1>
        <p class="text-sm text-gray-500 mt-0.5">Accès réservé aux agents autorisés de la Commission</p>
    </div>

    {{-- Statut de session --}}
    @if (session('status'))
        <div class="mb-4 p-3 bg-green-50 border border-ceeac-green rounded-lg text-sm text-ceeac-green font-medium">
            {{ session('status') }}
        </div>
    @endif

    {{-- Erreurs --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-ceeac-red rounded-lg text-sm text-ceeac-red" role="alert">
            <p class="font-semibold mb-1">Erreur de connexion :</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                Adresse e-mail
            </label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="w-full px-3 py-2 border {{ $errors->has('email') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none transition">
        </div>

        {{-- Mot de passe --}}
        <div class="mb-4">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="text-sm font-semibold text-gray-700">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-ceeac-blue hover:underline">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="w-full px-3 py-2 border {{ $errors->has('password') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none transition">
        </div>

        {{-- Se souvenir --}}
        <div class="mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" id="remember_me"
                       class="h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                <span class="text-sm text-gray-600">Se souvenir de moi</span>
            </label>
        </div>

        <button type="submit" class="btn-ceeac-primary w-full justify-center">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Se connecter
        </button>
    </form>
</x-guest-layout>
