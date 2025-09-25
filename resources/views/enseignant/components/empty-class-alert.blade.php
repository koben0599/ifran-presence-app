@props(['classe'])

<div class="flex flex-col items-center justify-center bg-orange-50 border border-orange-200 rounded-lg p-8 my-8 shadow">
    <svg class="w-16 h-16 text-orange-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <h2 class="text-2xl font-bold text-orange-700 mb-2">Aucun étudiant trouvé pour cette classe</h2>
    <p class="text-orange-600 mb-4">
        Aucun étudiant n'est actuellement associé à la classe <span class="font-semibold">{{ $classe->nom ?? 'N/A' }}</span>.<br>
        Pour saisir les présences, vous devez d'abord ajouter des étudiants à cette classe.
    </p>
    <a href="{{ route('admin.classes.edit', $classe->id ?? 0) }}" class="inline-flex items-center px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors shadow-lg">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Ajouter des étudiants à la classe
    </a>
</div>
