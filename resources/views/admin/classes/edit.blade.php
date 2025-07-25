@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8 border border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier la classe</h1>
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('admin.classes.update', $classe->id) }}" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label for="nom" class="block text-gray-700 font-medium mb-2">Nom de la classe</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $classe->nom) }}" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="niveau" class="block text-gray-700 font-medium mb-2">Niveau</label>
                <input type="text" name="niveau" id="niveau" value="{{ old('niveau', $classe->niveau ?? '') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="capacite" class="block text-gray-700 font-medium mb-2">Capacité</label>
                <input type="number" name="capacite" id="capacite" value="{{ old('capacite', $classe->capacite ?? '') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea name="description" id="description" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $classe->description ?? '') }}</textarea>
            </div>
            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.classes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Annuler</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 shadow">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection 