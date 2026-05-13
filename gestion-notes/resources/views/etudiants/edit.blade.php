@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold">Modifier l'étudiant</h1>
                <p class="text-sm text-gray-500">Mettez à jour les informations de l'étudiant.</p>
            </div>
            <a href="{{ route('etudiants.index') }}" class="text-sm text-blue-600 hover:underline">Retour à la liste</a>
        </div>

        <form action="{{ route('etudiants.update', $etudiant) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Matricule</label>
                <input type="text" name="matricule" value="{{ old('matricule', $etudiant->matricule) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $etudiant->nom) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Âge</label>
                <input type="number" name="age" value="{{ old('age', $etudiant->age) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Enregistrer</button>
        </form>
    </div>
@endsection
