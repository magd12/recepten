<x-layout title="Keukens">
    <h1>Keukens</h1>

    @foreach($cuisines as $cuisine)
        <div>
            <h2><a href="/cuisines/{{ $cuisine->id }}">{{ $cuisine->name }}</a></h2>
            <p>{{ $cuisine->description }}</p>
            <p>{{ $cuisine->recipes_count }} recepten</p>
        </div>
    @endforeach
</x-layout>
