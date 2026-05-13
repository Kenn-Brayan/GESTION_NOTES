@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold">Détail de la note</h1>
                <p class="text-sm text-gray-500">Information complète sur cette note.</p>
            </div>
            <a href="{{ route('notes.index') }}" class="text-sm text-blue-600 hover:underline">Retour à la liste</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-3 mb-8">
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Étudiant</p>
                <p class="mt-2 text-lg font-semibold text-gray-900">{{ $note->etudiant->nom ?? $note->matricule_etudiant }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Matière</p>
                <p class="mt-2 text-lg font-semibold text-gray-900">{{ $note->matiere->nom ?? '—' }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Évaluation</p>
                <p class="mt-2 text-lg font-semibold text-gray-900">{{ $note->evaluation }}</p>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <p class="text-sm text-gray-500">Date</p>
            <p class="mt-2 text-base text-gray-900">{{ $note->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>
@endsection
