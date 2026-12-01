<x-layout :title="$cuisine->name">
    <a href="/cuisines" class="back reveal">Alle keukens</a>

    <section class="headline headline-color k-{{ str($cuisine->name)->slug() }}">
        <p class="kicker reveal" style="--i: 1">{{ $cuisine->recipes->count() }} recepten</p>
        <h1>
            <span class="line"><span style="--i: 1">{{ $cuisine->name }}</span></span>
        </h1>
        <p class="lead reveal" style="--i: 4">{{ $cuisine->description }}</p>
    </section>

    @if($cuisine->recipes->isEmpty())
        <p class="empty">Nog geen recepten in deze keuken.</p>
    @else
        <div class="menu menu-short">
            <div class="menu-head">
                <span>Recepten uit deze keuken</span>
                <span class="num">Tijd</span>
                <span class="num">Per persoon</span>
            </div>
            @foreach($cuisine->recipes as $recipe)
                <a href="{{ route('recipes.show', $recipe) }}" class="menu-row k-{{ str($cuisine->name)->slug() }} reveal" style="--i: {{ $loop->index + 5 }}">
                    <span class="menu-title">
                        <h2>{{ $recipe->title }}</h2>
                        <span class="menu-intro">{{ $recipe->intro }}</span>
                    </span>
                    <span class="num">{{ $recipe->prep_time }} min</span>
                    <span class="num">€ {{ number_format($recipe->cost_per_person / 100, 2, ',', '.') }}</span>
                </a>
            @endforeach
        </div>
    @endif
</x-layout>
