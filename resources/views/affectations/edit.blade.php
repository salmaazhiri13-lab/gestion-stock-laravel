<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="container py-5">

        <h2 class="mb-4 text-center text-primary">Modifier l'affectation</h2>

        <form method="POST" action="{{ route('affectations.update', $affectation->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="materiel_id" class="form-label">Matériel *</label>
                <select name="materiel_id" id="materiel_id" class="form-control @error('materiel_id') is-invalid @enderror">
                    <option value="">Sélectionnez un matériel</option>
                    @foreach(App\Models\Materiel::all() as $materiel)
                        <option value="{{ $materiel->id }}" 
                            {{ $affectation->materiel_id == $materiel->id ? 'selected' : '' }}>
                            {{ $materiel->designation_objet }}
                        </option>
                    @endforeach
                </select>
                @error('materiel_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="personne" class="form-label">Affecté à *</label>
                <input type="text" name="personne" id="personne" class="form-control @error('personne') is-invalid @enderror"
                    value="{{ old('personne', $affectation->personne) }}">
                @error('personne')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3">
                <label for="observation" class="form-label">Observation</label>
                <textarea name="observation" id="observation" class="form-control">{{ old('observation', $affectation->observation) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('affectations.index') }}" class="btn btn-secondary">Annuler</a>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>