<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-indigo-900">Emplois du Temps - Semaine publiée</h1>
            <p class="text-gray-600 mt-2">Planification hebdomadaire des cours par classe</p>
            @if($semaineDebut && $semaineFin)
                <p class="text-lg font-bold text-indigo-700 mt-1">
                    Semaine du {{ \Carbon\Carbon::parse($semaineDebut)->format('d/m/Y') }}
                    au {{ \Carbon\Carbon::parse($semaineFin)->format('d/m/Y') }}
                </p>
            @else
                <p class="text-sm text-gray-500 mt-1">Aucune semaine publiée</p>
            @endif

            @include('admin.emplois._semaine_selector')
        </div>

        @include('admin.emplois._actions')
    </div>
</div>
