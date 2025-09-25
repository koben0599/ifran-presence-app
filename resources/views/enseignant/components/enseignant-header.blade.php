@props(['enseignant'])

<div class="mb-6 flex items-center gap-3 p-4 bg-gradient-to-r from-blue-100 to-blue-50 border-l-4 border-blue-400 rounded shadow-sm">
    <div class="flex-shrink-0">
        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
    </div>
    <div>
        <div class="text-sm text-blue-700 font-semibold">Enseignant de la séance :</div>
        <div class="text-lg font-bold text-blue-900">{{ $enseignant->prenom ?? '' }} {{ $enseignant->nom ?? '' }}</div>
    </div>
</div>
