<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes tâches
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('tasks.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Nouvelle tâche
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @forelse ($tasks as $task)
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-medium {{ $task->done ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                    {{ $task->title }}
                                </span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-600">
                                    {{ $task->category->name }}
                                </span>
                                @if ($task->done)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-green-50 text-green-600">Terminée</span>
                                @endif
                            </div>
                            @if ($task->description)
                                <p class="text-sm text-gray-500 mt-1">{{ $task->description }}</p>
                            @endif
                            @if ($task->due_date)
                                <p class="text-xs text-gray-400 mt-1">Échéance : {{ $task->due_date->format('d/m/Y') }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-indigo-600 underline">Modifier</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Supprimer cette tâche ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 underline">Supprimer</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        Aucune tâche pour le moment. Crée ta première tâche !
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
