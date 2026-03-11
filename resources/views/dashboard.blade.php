<x-app-layout>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-5">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold">Bienvenue, {{ Auth::user()->name }} !</h1>
            <p class="lead">Utilisez le menu ci-dessous pour gérer vos matériels et le stock.</p>
        </div>

        <div class="mb-5 d-flex flex-wrap gap-3 justify-content-center">
            <a href="{{ route('materiels.index') }}" class="btn btn-primary btn-lg">Materiels</a>
            <a href="{{ route('materiels.create') }}" class="btn btn-success btn-lg">Ajouter Matériel</a>
            <a href="{{ route('sortie.create') }}" class="btn btn-danger btn-lg">Sortie Stock</a>
            <a href="{{ route('affectations.menu') }}" class="btn btn-warning btn-lg text-white">Affecter Matériel</a>
            <a href="{{ route('etat.stock') }}" class="btn btn-info btn-lg text-white">Etat de Stock</a>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center py-4">
                    <div class="card-body">
                        <i class="fas fa-box fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Nombre de matériels</h5>
                        <p class="display-6 fw-bold">{{ \App\Models\Materiel::count() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center py-4">
                    <div class="card-body">
                        <i class="fas fa-layer-group fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Total objets</h5>
                        <p class="display-6 fw-bold">{{ \App\Models\Materiel::sum('nombre_objet') }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center py-4">
                    <div class="card-body">
                        <i class="fas fa-user-check fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Matériels affectés</h5>
                        <p class="display-6 fw-bold">{{ \App\Models\Materiel::whereNotNull('affectation')->count() }}</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>