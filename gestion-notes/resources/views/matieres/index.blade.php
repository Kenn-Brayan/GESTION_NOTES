@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Liste des matières</h1>
            <p class="text-sm text-gray-500">Toutes les matières enregistrées.</p>
        </div>
        <a href="{{ route('matieres.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Créer une matière</a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($matieres as $matiere)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $matiere->id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $matiere->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 space-x-2">
                            <a href="{{ route('matieres.show', $matiere) }}" class="text-blue-600 hover:underline">Voir</a>
                            <a href="{{ route('matieres.edit', $matiere) }}" class="text-indigo-600 hover:underline">Modifier</a>
                            <form action="{{ route('matieres.destroy', $matiere) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer cette matière ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-sm text-gray-500">Aucune matière trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
