<x-layout title="Keukens">
    <section class="page-head">
        <div class="reveal">
            <p class="kicker">{{ $cuisines->count() }} keukens</p>
            <h1>Keukens</h1>
        </div>
        <p class="reveal" style="--i: 2">Kies eerst een keuken. Daarna zie je alle recepten uit die keuken.</p>
    </section>

    <div class="bands">
        @foreach($cuisines as $cuisine)
            <a href="/cuisines/{{ $cuisine->id }}" class="band k-{{ str($cuisine->name)->slug() }} reveal" style="--i: {{ $loop->index + 3 }}">
                <h2>{{ $cuisine->name }}</h2>
                <p>{{ $cuisine->description }}</p>
                <span class="band-count">{{ $cuisine->recipes_count }} recepten</span>
            </a>
        @endforeach
    </div>
</x-layout>
