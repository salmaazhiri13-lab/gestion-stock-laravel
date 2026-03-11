<!DOCTYPE html>
<html>
<head>
    <title>Modifier matériel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Modifier matériel</h4>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('materiels.update', $materiel->id) }}">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Numero ordre</label>
                        <input name="numero_ordre" class="form-control"
                        value="{{ $materiel->numero_ordre }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date inscription</label>
                        <input type="date" name="date_inscription" class="form-control"
                        value="{{ $materiel->date_inscription }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Designation</label>
                        <input name="designation_objet" class="form-control"
                        value="{{ $materiel->designation_objet }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Provenance et Numero de facture</label>
                        <input name="pprovenance_etNumFacture" class="form-control"
                        value="{{ $materiel->provenance_etNumFacture }}">
                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre objet</label>
                        <input type="number" name="nombre_objet" class="form-control"
                        value="{{ $materiel->nombre_objet }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Affectation</label>
                        <input name="affectation" class="form-control"
                        value="{{ $materiel->affectation }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prix unitaire</label>
                        <input name="prix_unitaire" class="form-control"
                        value="{{ $materiel->prix_unitaire }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Observation</label>
                        <textarea name="observation" class="form-control">{{ $materiel->observation }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date radiation</label>
                        <input type="date" name="date_radiation" class="form-control"
                        value="{{ $materiel->date_radiation }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Motif radiation</label>
                        <input name="motif_radiation" class="form-control"
                        value="{{ $materiel->motif_radiation }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Numéro PV</label>
                        <input name="numero_pv" class="form-control"
                        value="{{ $materiel->numero_pv }}">
                    </div>

                </div>

                <div class="mt-3">

                    <button class="btn btn-success">
                        Modifier
                    </button>

                    <a href="{{ route('materiels.index') }}" class="btn btn-secondary">
                        Retour
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>