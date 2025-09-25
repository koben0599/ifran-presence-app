
@props(['etudiants', 'message'])

<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
    <div class="flex items-center">
        <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 class="text-lg font-medium text-blue-800">Consultation des présences</h3>
            <p class="text-blue-700 mt-1">
                Vous ne pouvez pas saisir les présences pour ce cours.<br>
                Voici la liste des présences enregistrées :
            </p>
        </div>
    </div>
</div>

@if($message)
    <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 rounded-lg p-4 mb-6">
        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        {{ $message }}
    </div>
@endif

<div class="overflow-x-auto my-8">
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avatar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $etudiant)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <img src="{{ $etudiant->avatar_url }}" alt="Avatar" class="w-10  rounded-full shadow">
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">{{ $etudiant->full_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $etudiant->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Étudiant</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

