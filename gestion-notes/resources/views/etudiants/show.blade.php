@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold">Détails de l'étudiant</h1>
                <p class="text-sm text-gray-500">Informations et notes de l'étudiant.</p>
            </div>
            <a href="{{ route('etudiants.index') }}" class="text-sm text-blue-600 hover:underline">Retour à la liste</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-3 mb-8">
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Matricule</p>
                <p class="mt-2 text-lg font-semibold text-gray-900">{{ $etudiant->matricule }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Nom</p>
                <p class="mt-2 text-lg font-semibold text-gray-900">{{ $etudiant->nom }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Âge</p>
                <p class="mt-2 text-lg font-semibold text-gray-900">{{ $etudiant->age }}</p>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold">Notes</h2>
                <a href="{{ route('notes.create') }}" class="text-sm text-blue-600 hover:underline">Ajouter une note</a>
            </div>

            @if($etudiant->notes->isEmpty())
                <p class="text-sm text-gray-500">Aucune note enregistrée pour cet étudiant.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Évaluation</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($etudiant->notes as $note)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $note->matiere->nom ?? '—' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $note->evaluation }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $note->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
