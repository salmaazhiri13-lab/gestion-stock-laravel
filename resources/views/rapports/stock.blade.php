<x-app-layout>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle me-1"></i> Retour au Tableau de bord
            </a>
        </div>

        <h2 class="mb-4 text-center text-primary">Etat de Stock</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Numero d'ordre</th>
                        <th>Designation</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materiels as $m)
                    <tr>
                        <td>{{ $m->numero_ordre }}</td>
                        <td>{{ $m->designation_objet }}</td>
                        <td>{{ $m->nombre_objet }}</td>
                        <td>{{ number_format($m->prix_unitaire, 2, '.', ',') }} MAD</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>