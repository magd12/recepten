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
            <a href="{{ route('recipes.show', $recipe) }}" class="menu-row k-{{ str($recipe->cuisine->name)->slug() }} reveal" style="--i: {{ $loop->index }}">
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
