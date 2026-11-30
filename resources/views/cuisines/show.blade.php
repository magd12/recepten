<x-layout :title="$cuisine->name">
    <h1>{{ $cuisine->name }}</h1>
    <p>{{ $cuisine->description }}</p>

    <h2>Recepten uit deze keuken</h2>

    @if($cuisine->recipes->isEmpty())
        <p>Nog geen recepten in deze keuken.</p>
    @else
        <ul>
            @foreach($cuisine->recipes as $recipe)
                <li>
                    <a href="/recipes/{{ $recipe->id }}">{{ $recipe->title }}</a>
                    ({{ $recipe->prep_time }} minuten)
                </li>
            @endforeach
        </ul>
    @endif

    <a href="/cuisines">Terug naar alle keukens</a>
</x-layout>
