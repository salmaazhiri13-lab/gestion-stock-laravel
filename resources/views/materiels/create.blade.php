<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Ajouter matériel</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-5">
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle me-1"></i> Retour au Tableau de bord
            </a>
        </div>
        <h2>Ajouter matériel</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('materiels.store') }}">
            @csrf

            <div class="mb-3">
                <label for="numero_ordre" class="form-label">Numéro d’ordre *</label>
                <input type="text" id="numero_ordre" name="numero_ordre" class="form-control @error('numero_ordre') is-invalid @enderror"
                    value="{{ old('numero_ordre') }}" placeholder="Numero ordre">
                @error('numero_ordre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="date_inscription" class="form-label">Date d’inscription *</label>
                <input type="date" id="date_inscription" name="date_inscription" class="form-control @error('date_inscription') is-invalid @enderror"
                    value="{{ old('date_inscription') }}">
                @error('date_inscription')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="designation_objet" class="form-label">Désignation *</label>
                <input type="text" id="designation_objet" name="designation_objet" class="form-control @error('designation_objet') is-invalid @enderror"
                    value="{{ old('designation_objet') }}" placeholder="Designation">
                @error('designation_objet')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="provenance_etNumFacture" class="form-label">Provenance et Numéro de facture</label>
                <input type="text" id="provenance_etNumFacture" name="provenance_etNumFacture" class="form-control"
                    value="{{ old('provenance_etNumFacture') }}" placeholder="Provenance et Numéro de facture">
            </div>

            <div class="mb-3">
                <label for="nombre_objet" class="form-label">Nombre d’objets *</label>
                <input type="number" id="nombre_objet" name="nombre_objet" class="form-control @error('nombre_objet') is-invalid @enderror"
                    value="{{ old('nombre_objet') }}" placeholder="Nombre">
                @error('nombre_objet')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="prix_unitaire" class="form-label">Prix unitaire *</label>
                <input type="text" id="prix_unitaire" name="prix_unitaire" class="form-control @error('prix_unitaire') is-invalid @enderror"
                    value="{{ old('prix_unitaire') }}" placeholder="Prix unitaire">
                @error('prix_unitaire')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="affectation" class="form-label">Affectation</label>
                <input type="text" id="affectation" name="affectation" class="form-control" value="{{ old('affectation') }}" placeholder="Affectation">
            </div>

            <div class="mb-3">
                <label for="observation" class="form-label">Observation</label>
                <textarea id="observation" name="observation" class="form-control" placeholder="Observation">{{ old('observation') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="date_radiation" class="form-label">Date de radiation</label>
                <input type="date" id="date_radiation" name="date_radiation" class="form-control" value="{{ old('date_radiation') }}">
            </div>

            <div class="mb-3">
                <label for="motif_radiation" class="form-label">Motif de radiation</label>
                <input type="text" id="motif_radiation" name="motif_radiation" class="form-control" value="{{ old('motif_radiation') }}">
            </div>

            <div class="mb-3">
                <label for="numero_pv" class="form-label">Numéro PV</label>
                <input type="text" id="numero_pv" name="numero_pv" class="form-control" value="{{ old('numero_pv') }}">
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
        </form>

    </body>
</html>