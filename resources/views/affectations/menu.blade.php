<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle me-1"></i> Retour au Tableau de bord
            </a>
        </div>
        <h2 class="mb-4 text-center text-primary">Gestion des Affectations</h2>
        <p class="text-center mb-5">Choisissez une action ci-dessous :</p>

        <div class="row g-4 justify-content-center">

            {{-- Ajouter --}}
            <div class="col-md-3">
                <a href="{{ route('affectations.create') }}" class="card text-center shadow-sm p-4 text-decoration-none text-dark h-100 hover-scale">
                    <i class="bi bi-plus-circle fs-1 text-success mb-3"></i>
                    <h5>Ajouter</h5>
                    <p>Ajouter une nouvelle affectation</p>
                </a>
            </div>

            {{-- Modifier / Supprimer --}}
            <div class="col-md-3">
                <a href="{{ route('affectations.index') }}" class="card text-center shadow-sm p-4 text-decoration-none text-dark h-100 hover-scale">
                    <i class="bi bi-pencil-square fs-1 text-primary mb-3"></i>
                    <h5>Modifier / Supprimer</h5>
                    <p>Modifier ou supprimer une affectation existante</p>
                </a>
            </div>

            {{-- Liste --}}
            <div class="col-md-3">
                <a href="{{ route('affectations.index') }}" class="card text-center shadow-sm p-4 text-decoration-none text-dark h-100 hover-scale">
                    <i class="bi bi-card-list fs-1 text-info mb-3"></i>
                    <h5>Liste</h5>
                    <p>Voir toutes les affectations</p>
                </a>
            </div>

        </div>
    </div>

    <style>
    .hover-scale:hover {
        transform: scale(1.05);
        transition: transform 0.3s;
    }
    .card {
        border-radius: 15px;
        cursor: pointer;
    }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>