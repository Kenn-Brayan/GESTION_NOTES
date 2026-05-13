<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Gestion Notes') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-gray-100 text-gray-900">
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ url('/') }}" class="text-xl font-semibold text-gray-900">{{ config('app.name', 'Gestion Notes') }}</a>
                <p class="text-sm text-gray-500 mt-1">Gestion des étudiants, matières et notes</p>
            </div>
            <nav class="flex flex-wrap gap-3">
                <a href="{{ route('etudiants.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Étudiants</a>
                <a href="{{ route('matieres.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Matières</a>
                <a href="{{ route('notes.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Notes</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-800">
                <strong>Erreur :</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
