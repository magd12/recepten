<x-layout :title="$recipe->title">
    <h1>{{ $recipe->title }}</h1>
    <p>{{ $recipe->intro }}</p>

    <p>Keuken: <a href="/cuisines/{{ $recipe->cuisine_id }}">{{ $recipe->cuisine->name }}</a></p>
    <p>Bereidingstijd: {{ $recipe->prep_time }} minuten</p>
    <p>Voor {{ $recipe->servings }} personen</p>
    <p>Kosten per persoon: € {{ number_format($recipe->cost_per_person / 100, 2, ',', '.') }}</p>

    @if($recipe->source)
        <p>Bron: {{ $recipe->source }}</p>
    @endif

    <h2>Bereiding</h2>

    <ol>
        @foreach($recipe->steps as $step)
            <li>
                {{ $step->description }}
                @if($step->tip)
                    <p><em>Tip: {{ $step->tip }}</em></p>
                @endif
            </li>
        @endforeach
    </ol>

    <p><a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-primary">Bewerken</a></p>

    <form action="{{ route('recipes.destroy', $recipe) }}"
          method="POST"
          onsubmit="return confirm('Weet je zeker dat je dit recept wilt verwijderen?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Verwijderen</button>
    </form>

    <a href="{{ route('recipes.index') }}">Terug naar alle recepten</a>
</x-layout>
