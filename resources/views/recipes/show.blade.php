<x-layout :title="$recipe->title">
    <a href="{{ route('recipes.index') }}" class="back reveal">Alle recepten</a>

    <section class="headline k-{{ str($recipe->cuisine->name)->slug() }}">
        <a href="/cuisines/{{ $recipe->cuisine_id }}" class="tag reveal" style="--i: 1">{{ $recipe->cuisine->name }}</a>
        <h1>
            <span class="line"><span style="--i: 1">{{ $recipe->title }}</span></span>
        </h1>
        <p class="lead reveal" style="--i: 4">{{ $recipe->intro }}</p>
    </section>

    <div class="recipe-body k-{{ str($recipe->cuisine->name)->slug() }}">
        <aside class="spec reveal" style="--i: 5">
            <dl>
                <div>
                    <dt>Tijd</dt>
                    <dd>{{ $recipe->prep_time }} <small>min</small></dd>
                </div>
                <div>
                    <dt>Personen</dt>
                    <dd>{{ $recipe->servings }}</dd>
                </div>
                <div>
                    <dt>Per persoon</dt>
                    <dd>€ {{ number_format($recipe->cost_per_person / 100, 2, ',', '.') }}</dd>
                </div>
                @if($recipe->source)
                    <div>
                        <dt>Bron</dt>
                        <dd class="spec-text">{{ $recipe->source }}</dd>
                    </div>
                @endif
            </dl>

            <div class="spec-actions">
                <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-primary">Bewerken</a>

                <form action="{{ route('recipes.destroy', $recipe) }}"
                      method="POST"
                      onsubmit="return confirm('Weet je zeker dat je dit recept wilt verwijderen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Verwijderen</button>
                </form>
            </div>
        </aside>

        <section>
            <div class="method-head reveal" style="--i: 6">
                <h2>Bereiding</h2>
                <span>{{ $recipe->steps->count() }} stappen</span>
            </div>

            @if($recipe->steps->isEmpty())
                <p class="empty">Voor dit recept zijn nog geen stappen.</p>
            @else
                <ol class="steps">
                    @foreach($recipe->steps as $step)
                        <li class="reveal" style="--i: {{ $loop->index + 7 }}">
                            <span class="step-no">{{ $step->step_number }}</span>
                            <div class="step-text">
                                <p>{{ $step->description }}</p>
                                @if($step->tip)
                                    <p class="tip"><strong>Tip</strong>{{ $step->tip }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>
</x-layout>
