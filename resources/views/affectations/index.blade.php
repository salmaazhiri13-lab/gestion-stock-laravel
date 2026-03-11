<x-app-layout>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="container py-5">

    <h2 class="mb-4 text-center text-primary">Liste des Affectations</h2>

    <div class="d-flex justify-content-between mb-4">
        <a href="{{ route('affectations.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Nouvelle Affectation
        </a>
            <a href="{{ route('affectations.menu') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left-circle"></i> Menu Affecter Matériel
    </a>
    </div>

    <div class="row g-4">
        @foreach($affectations as $aff)
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-box-seam text-primary me-2"></i> {{ $aff->materiel->designation_objet }}
                    </h5>
                    <p>
                        <i class="bi bi-people text-success me-1"></i> Affecté à: 
                        <span class="badge bg-warning text-dark">{{ $aff->personne }}</span>
                    </p>
                    <p>
                        <i class="bi bi-calendar-date text-info me-1"></i> Date: {{ $aff->date_affectation }}
                    </p>
                    @if($aff->observation)
                    <p>
                        <i class="bi bi-card-text me-1"></i> {{ $aff->observation }}
                    </p>
                    @endif

                    <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('affectations.edit', $aff->id) }}" class="text-primary me-3" title="Modifier">
                            <i class="bi bi-pencil-square fs-5"></i>
                        </a>
                        <form action="{{ route('affectations.destroy', $aff->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger p-0" 
                                    onclick="return confirm('Supprimer cette affectation ?')" 
                                    title="Supprimer">
                                <i class="bi bi-trash fs-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>