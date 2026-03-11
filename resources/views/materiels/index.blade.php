<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste du matériel</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <style>
            body {
                background: #f5f6fa;
            }

            h2 {
                font-weight: 600;
                color: #343a40;
            }

            .btn-add, .btn-dashboard {
                border-radius: 50px;
                padding: 10px 20px;
                font-weight: 500;
            }

            .btn-add:hover {
                background-color: #28a745;
                color: #fff;
            }

            .btn-dashboard:hover {
                background-color: #6c757d;
                color: #fff;
            }

            table th, table td {
                vertical-align: middle;
            }

            .action-icons i {
                transition: transform 0.2s;
            }

            .action-icons i:hover {
                transform: scale(1.2);
            }
        </style>
    </head>
    <body class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Liste du matériel</h2>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-dashboard">
                <i class="bi bi-speedometer2 me-1"></i> Tableau de bord
            </a>
        </div>

        <a href="{{ route('materiels.create') }}" class="btn btn-success mb-3 btn-add">
            <i class="bi bi-plus-circle me-2"></i> Ajouter matériel
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>N° ordre</th>
                        <th>Désignation</th>
                        <th>Quantité</th>
                        <th>Affectation</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($materiels as $m)
                    <tr>
                        <td>{{ $m->numero_ordre }}</td>
                        <td>{{ $m->designation_objet }}</td>
                        <td>{{ $m->nombre_objet }}</td>
                        <td>{{ $m->affectation ?? '-' }}</td>
                        <td class="action-icons">

                            <a href="{{ route('materiels.edit',$m->id) }}" class="text-primary me-3" title="Modifier">
                                <i class="bi bi-pencil-square fs-5"></i>
                            </a>

                            <form action="{{ route('materiels.destroy',$m->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link text-danger p-0" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce matériel ?')"
                                title="Supprimer">
                                    <i class="bi bi-trash fs-5"></i>
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>