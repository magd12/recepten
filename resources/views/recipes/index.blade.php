<x-layout title="Recepten">
    <h1>Recepten</h1>

    <p><a href="{{ route('recipes.create') }}">Nieuw recept toevoegen</a></p>

    @if($recipes->isEmpty())
        <p>Geen recepten gevonden.</p>
    @else
        @foreach($recipes as $recipe)
            <div>
                <h2><a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a></h2>
                <p>{{ $recipe->intro }}</p>
                <p>Keuken: {{ $recipe->cuisine->name }}</p>
                <p>Bereidingstijd: {{ $recipe->prep_time }} minuten</p>
                <p>Kosten per persoon: € {{ number_format($recipe->cost_per_person / 100, 2, ',', '.') }}</p>
            </div>
        @endforeach
    @endif
</x-layout>
