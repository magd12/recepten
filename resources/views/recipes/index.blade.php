<x-layout title="Recepten">
    <section class="page-head">
        <div class="reveal">
            <p class="kicker">Menukaart</p>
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
               autocomplete="off"
               value="{{ request('zoek') }}">
        <button type="submit" class="btn btn-primary">Zoeken</button>
    </form>

    <div id="resultaten">
        @include('recipes.partials.list')
    </div>

    <script src="{{ asset('js/zoeken.js') }}"></script>
</x-layout>
