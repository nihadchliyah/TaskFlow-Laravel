<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600 mb-6">Bienvenue sur TaskFlow, votre gestionnaire de tâches simple.</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="text-2xl font-bold text-indigo-600">{{ $stats['total_tasks'] }}</div>
                        <div class="text-sm text-gray-500">Tâches au total</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="text-2xl font-bold text-green-600">{{ $stats['done_tasks'] }}</div>
                        <div class="text-sm text-gray-500">Terminées</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="text-2xl font-bold text-orange-500">{{ $stats['pending_tasks'] }}</div>
                        <div class="text-sm text-gray-500">En attente</div>
                    </div>
                </div>

                @auth
                    <a href="{{ route('tasks.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Voir mes tâches
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Se connecter pour commencer
                    </a>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
