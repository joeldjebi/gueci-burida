@include('layouts.header')
@include('layouts.menu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-check me-2"></i>{{ $title }}
                    </h4>
                    <div>
                        <a href="{{ route('rdv-promoteurs.edit', $rdv_promoteur) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit me-1"></i>Modifier
                        </a>
                        <a href="{{ route('rdv-promoteurs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Informations générales</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">ID :</th>
                                    <td>{{ $rdv_promoteur->id }}</td>
                                </tr>
                                <tr>
                                    <th>Promoteur :</th>
                                    <td>
                                        @if($rdv_promoteur->promoteur)
                                            <strong>{{ $rdv_promoteur->promoteur->nom }}</strong>
                                        @else
                                            <span class="text-muted">Non spécifié</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Demande :</th>
                                    <td>
                                        @if($rdv_promoteur->demande)
                                            <a href="{{ route('demandes.show', $rdv_promoteur->demande) }}" class="text-decoration-none">
                                                <strong>Demande #{{ $rdv_promoteur->demande->id }}</strong>
                                            </a>
                                        @else
                                            <span class="text-muted">Non spécifiée</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Date et heure :</th>
                                    <td><strong>{{ $rdv_promoteur->date_et_heure }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Provenance :</th>
                                    <td>
                                        @if($rdv_promoteur->provenance)
                                            <span class="badge bg-info">{{ $rdv_promoteur->provenance }}</span>
                                        @else
                                            <span class="text-muted">Non spécifiée</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">Informations complémentaires</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Burida :</th>
                                    <td>
                                        @if($rdv_promoteur->burida)
                                            <strong>{{ $rdv_promoteur->burida->nom }}</strong>
                                        @else
                                            <span class="text-muted">Non spécifié</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Fichier :</th>
                                    <td>
                                        @if($rdv_promoteur->fichier)
                                            <a href="{{ route('rdv-promoteurs.download', $rdv_promoteur) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download me-1"></i>Télécharger
                                            </a>
                                        @else
                                            <span class="text-muted">Aucun fichier</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Créé par :</th>
                                    <td>
                                        @if($rdv_promoteur->createdBy)
                                            <strong>{{ $rdv_promoteur->createdBy->nom }}</strong>
                                        @else
                                            <span class="text-muted">Non spécifié</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Date de création :</th>
                                    <td>{{ $rdv_promoteur->created_at ? $rdv_promoteur->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Dernière modification :</th>
                                    <td>{{ $rdv_promoteur->updated_at ? $rdv_promoteur->updated_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">Description</h5>
                            <div class="card">
                                <div class="card-body">
                                    <p class="mb-0">{{ $rdv_promoteur->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <form action="{{ route('rdv-promoteurs.destroy', $rdv_promoteur) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-1"></i>Supprimer
                                    </button>
                                </form>
                                <div>
                                    <a href="{{ route('rdv-promoteurs.edit', $rdv_promoteur) }}" class="btn btn-warning me-2">
                                        <i class="fas fa-edit me-1"></i>Modifier
                                    </a>
                                    <a href="{{ route('rdv-promoteurs.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-list me-1"></i>Liste
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
