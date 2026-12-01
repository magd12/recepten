<x-layout title="Smaakmakers">
    <section class="poster">
        <p class="kicker reveal">Recepten voor studenten</p>
        <h1>
            <span class="line"><span style="--i: 0">Goedkoop.</span></span>
            <span class="line"><span style="--i: 1">Snel.</span></span>
            <span class="line"><span class="tomato" style="--i: 2">Lekker.</span></span>
        </h1>
        <div class="poster-foot reveal" style="--i: 6">
            <p class="lead">Eenvoudige recepten uit {{ $cuisines->count() }} keukens. Bij elk recept zie je meteen de bereidingstijd en de kosten per persoon.</p>
            <div class="buttons">
                <a href="/recipes" class="btn btn-primary">Alle recepten</a>
                <a href="/cuisines" class="btn btn-secondary">Kies een keuken</a>
            </div>
        </div>
    </section>

    <div class="marquee reveal" style="--i: 8">
        <div class="marquee-track">
            @foreach($cuisines as $cuisine)
                <a href="/cuisines/{{ $cuisine->id }}" class="k-{{ str($cuisine->name)->slug() }}">{{ $cuisine->name }}</a>
            @endforeach
            @foreach($cuisines as $cuisine)
                <a href="/cuisines/{{ $cuisine->id }}" class="k-{{ str($cuisine->name)->slug() }}" aria-hidden="true" tabindex="-1">{{ $cuisine->name }}</a>
            @endforeach
        </div>
    </div>
</x-layout>
