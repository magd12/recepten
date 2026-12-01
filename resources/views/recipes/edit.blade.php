<x-layout :title="'Bewerken: ' . $recipe->title">
    <section class="page-head reveal">
        <div>
            <h1>Recept bewerken</h1>
            <p>{{ $recipe->title }}</p>
        </div>
    </section>

    <form action="{{ route('recipes.update', $recipe) }}" method="POST" class="form-card reveal" style="--i: 1">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Titel</label>
            <input type="text"
                   class="form-control @error('title') is-invalid @enderror"
                   id="title"
                   name="title"
                   value="{{ old('title', $recipe->title) }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="intro" class="form-label">Korte inleiding</label>
            <textarea class="form-control @error('intro') is-invalid @enderror"
                      id="intro"
                      name="intro"
                      rows="3">{{ old('intro', $recipe->intro) }}</textarea>
            @error('intro')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="cuisine_id" class="form-label">Keuken</label>
            <select class="form-select @error('cuisine_id') is-invalid @enderror"
                    id="cuisine_id"
                    name="cuisine_id">
                <option value="">-- Kies een keuken --</option>
                @foreach($cuisines as $cuisine)
                    <option value="{{ $cuisine->id }}"
                            {{ old('cuisine_id', $recipe->cuisine_id) == $cuisine->id ? 'selected' : '' }}>
                        {{ $cuisine->name }}
                    </option>
                @endforeach
            </select>
            @error('cuisine_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grid">
            <div class="mb-3">
                <label for="prep_time" class="form-label">Bereidingstijd in minuten</label>
                <input type="number"
                       class="form-control @error('prep_time') is-invalid @enderror"
                       id="prep_time"
                       name="prep_time"
                       value="{{ old('prep_time', $recipe->prep_time) }}">
                @error('prep_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="servings" class="form-label">Aantal personen</label>
                <input type="number"
                       class="form-control @error('servings') is-invalid @enderror"
                       id="servings"
                       name="servings"
                       value="{{ old('servings', $recipe->servings) }}">
                @error('servings')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="cost_per_person" class="form-label">Kosten per persoon in euro</label>
                <input type="number"
                       class="form-control @error('cost_per_person') is-invalid @enderror"
                       id="cost_per_person"
                       name="cost_per_person"
                       step="0.01"
                       min="0"
                       value="{{ old('cost_per_person', $recipe->cost_per_person / 100) }}">
                @error('cost_per_person')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="source" class="form-label">Bron, niet verplicht</label>
            <input type="text"
                   class="form-control @error('source') is-invalid @enderror"
                   id="source"
                   name="source"
                   value="{{ old('source', $recipe->source) }}">
            @error('source')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Opslaan</button>
            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-secondary">Annuleren</a>
        </div>
    </form>
</x-layout>
