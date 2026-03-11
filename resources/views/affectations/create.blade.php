<x-app-layout>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.form-container{
    max-width:600px;
    margin:auto;
}
.card-form{
    padding:35px;
    border-radius:10px;
    border:none;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}
.form-control, .form-select{
    height:48px;
    border-radius:6px;
}
.form-control:focus,
.form-select:focus{
    box-shadow:none;
    border-color:#0d6efd;
}
.btn-affecter{
    background:#198754;
    border:none;
    padding:12px;
    font-weight:600;
    border-radius:6px;
    transition:0.2s;
}
.btn-affecter:hover{
    background:#157347;
}
.btn-back{
    background:#0d6efd;
    border:none;
    padding:10px;
    font-weight:600;
    border-radius:6px;
    transition:0.2s;
    color:#fff;
    margin-bottom:15px;
}
.btn-back:hover{
    background:#0b5ed7;
}
</style>

<div class="container py-5">

    <div class="form-container">

        <!-- Bouton retour au menu des affectations -->
        <a href="{{ route('affectations.menu') }}" class="btn btn-back w-100">
            <i class="bi bi-arrow-left me-2"></i> Retour au menu des affectations
        </a>

        <div class="card card-form mt-3">

            <h3 class="text-center mb-4 text-secondary">Affecter Matériel</h3>

            <form method="POST" action="{{ route('affectations.store') }}">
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
                    <label class="form-label">Personne ou Salle</label>
                    <input type="text" name="personne" class="form-control" placeholder="Ex: Salle 101 ou Mr Ahmed" required>
                </div>


                <button type="submit" class="btn btn-affecter w-100 rounded-pill">Affecter</button>

            </form>

        </div>
    </div>
</div>

</x-app-layout>