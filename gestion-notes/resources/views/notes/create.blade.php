@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold">Ajouter une note</h1>
                <p class="text-sm text-gray-500">Enregistrez une note pour un étudiant et une matière.</p>
            </div>
            <a href="{{ route('notes.index') }}" class="text-sm text-blue-600 hover:underline">Retour à la liste</a>
        </div>

        <form action="{{ route('notes.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Étudiant</label>
                <select name="matricule_etudiant" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Sélectionner un étudiant --</option>
                    @foreach($etudiants as $etudiant)
                        <option value="{{ $etudiant->matricule }}" {{ old('matricule_etudiant') == $etudiant->matricule ? 'selected' : '' }}>{{ $etudiant->matricule }} - {{ $etudiant->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Matière</label>
                <select name="matiere_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Sélectionner une matière --</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>{{ $matiere->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Évaluation</label>
                <input type="number" name="evaluation" step="0.1" min="0" max="20" value="{{ old('evaluation') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Enregistrer</button>
        </form>
    </div>
@endsection
