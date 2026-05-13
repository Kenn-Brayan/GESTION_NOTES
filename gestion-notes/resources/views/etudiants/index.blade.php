@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold">Liste des étudiants</h1>
            <p class="text-sm text-gray-500">Tous les étudiants enregistrés dans la base de données.</p>
        </div>
        <a href="{{ route('etudiants.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Créer un étudiant</a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matricule</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Âge</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($etudiants as $etudiant)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $etudiant->matricule }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $etudiant->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $etudiant->age }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 space-x-2">
                            <a href="{{ route('etudiants.show', $etudiant) }}" class="text-blue-600 hover:underline">Voir</a>
                            <a href="{{ route('etudiants.edit', $etudiant) }}" class="text-indigo-600 hover:underline">Modifier</a>
                            <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer cet étudiant ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">Aucun étudiant trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
