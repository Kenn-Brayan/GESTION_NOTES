@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold">Détails de la matière</h1>
                <p class="text-sm text-gray-500">Informations et notes associées à cette matière.</p>
            </div>
            <a href="{{ route('matieres.index') }}" class="text-sm text-blue-600 hover:underline">Retour à la liste</a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-gray-50 p-5 mb-8">
            <p class="text-sm text-gray-500">Nom de la matière</p>
            <p class="mt-2 text-xl font-semibold text-gray-900">{{ $matiere->nom }}</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="text-xl font-semibold mb-4">Notes de la matière</h2>

            @if($matiere->notes->isEmpty())
                <p class="text-sm text-gray-500">Aucune note enregistrée pour cette matière.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Évaluation</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($matiere->notes as $note)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $note->etudiant->nom ?? '—' }}</td>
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
