<x-app-layout>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

    .form-container{
        max-width:600px;
        margin:auto;
    }

    .card-form{
        padding:35px;
        border-radius:12px;
        border:none;
        box-shadow:0 6px 20px rgba(0,0,0,0.08);
    }

    .form-control, .form-select{
        height:48px;
        border-radius:8px;
    }

    .form-control:focus,
    .form-select:focus{
        box-shadow:none;
        border-color:#0d6efd;
    }

    .btn-save{
        background:#0d6efd;
        border:none;
        padding:12px;
        font-weight:600;
        border-radius:30px;
        transition:0.2s;
    }

    .btn-save:hover{
        background:#0b5ed7;
    }

    </style>

    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle me-1"></i> Retour au Tableau de bord
            </a>
        </div>
        <div class="form-container">

            <div class="card card-form">

                <h3 class="text-center mb-4 text-primary">Sortie de Stock</h3>

                <form method="POST" action="{{ route('sortie.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Matériel</label>

                        <select name="materiel_id" class="form-select" required>
                            <option value="">Choisir matériel</option>
                            @foreach($materiels as $m)
                            <option value="{{ $m->id }}">
                                {{ $m->designation_objet }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <input type="number" name="quantite" class="form-control" placeholder="Entrer la quantité" required >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Demandeur</label>
                        <input type="text" name="demandeur" class="form-control" placeholder="Nom du demandeur" required >
                    </div>


                    <div class="mb-4">
                        <label class="form-label">Observation</label>
                        <input type="text" name="observation" class="form-control" placeholder="Observation (optionnel)" >
                    </div>

                    <button type="submit" class="btn btn-save w-100">
                    Enregistrer
                    </button>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>