<x-layout title="Recepten">
    <section class="page-head">
        <div class="reveal">
            <p class="kicker">{{ $recipes->count() }} op de kaart</p>
            <h1>Recepten</h1>
        </div>
        <a href="{{ route('recipes.create') }}" class="btn btn-primary reveal" style="--i: 2">Nieuw recept toevoegen</a>
    </section>

    <form method="GET" action="{{ route('recipes.index') }}" class="search reveal" style="--i: 3">
        <input type="text"
               id="zoek"
               name="zoek"
               placeholder="Zoek op titel..."
               aria-label="Zoek op titel"
               value="{{ request('zoek') }}">
        <button type="submit" class="btn btn-primary">Zoeken</button>
    </form>

    @if($recipes->isEmpty())
        <p class="empty">Geen recepten gevonden.</p>
    @else
        <div class="menu">
            <div class="menu-head">
                <span>Recept</span>
                <span>Keuken</span>
                <span class="num">Tijd</span>
                <span class="num">Per persoon</span>
            </div>
            @foreach($recipes as $recipe)
                <a href="{{ route('recipes.show', $recipe) }}" class="menu-row k-{{ str($recipe->cuisine->name)->slug() }} reveal" style="--i: {{ $loop->index + 4 }}">
                    <span class="menu-title">
                        <h2>{{ $recipe->title }}</h2>
                        <span class="menu-intro">{{ $recipe->intro }}</span>
                    </span>
                    <span class="tag">{{ $recipe->cuisine->name }}</span>
                    <span class="num">{{ $recipe->prep_time }} min</span>
                    <span class="num">€ {{ number_format($recipe->cost_per_person / 100, 2, ',', '.') }}</span>
                </a>
            @endforeach
        </div>
    @endif
</x-layout>
