@if(isset($semainesPubliees) && $semainesPubliees->count() > 0)
<form method="GET" action="" class="mt-2">
    <label for="semaine" class="mr-2 text-sm font-medium text-gray-700">Afficher la semaine :</label>
    <select name="semaine" id="semaine" class="border rounded px-2 py-1" onchange="this.form.submit()">
        @foreach($semainesPubliees as $s)
            <option value="{{ \Carbon\Carbon::parse($s->date_debut_semaine)->format('Y-m-d') }}"
                    @if($semaineDebut && \Carbon\Carbon::parse($s->date_debut_semaine)->eq($semaineDebut)) selected @endif>
                Semaine du {{ \Carbon\Carbon::parse($s->date_debut_semaine)->format('d/m/Y') }}
                au {{ \Carbon\Carbon::parse($s->date_fin_semaine)->format('d/m/Y') }}
            </option>
        @endforeach
    </select>

    @foreach(request()->except('semaine') as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
</form>
@endif
