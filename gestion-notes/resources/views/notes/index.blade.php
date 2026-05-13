@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Liste des notes</h1>
            <p class="text-sm text-gray-500">Toutes les notes enregistrées dans le système.</p>
        </div>
        <a href="{{ route('notes.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Ajouter une note</a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Évaluation</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($notes as $note)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $note->etudiant->nom ?? $note->matricule_etudiant }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $note->matiere->nom ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $note->evaluation }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 space-x-2">
                            <a href="{{ route('notes.show', $note) }}" class="text-blue-600 hover:underline">Voir</a>
                            <a href="{{ route('notes.edit', $note) }}" class="text-indigo-600 hover:underline">Modifier</a>
                            <form action="{{ route('notes.destroy', $note) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer cette note ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">Aucune note trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
