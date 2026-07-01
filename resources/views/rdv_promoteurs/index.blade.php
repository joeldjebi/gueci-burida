@include('layouts.header')
@include('layouts.menu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>{{ $title }}
                    </h4>
                    <a href="{{ route('rdv-promoteurs.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Nouveau rendez-vous
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('rdv-promoteurs.index') }}" class="row g-3">
                                <div class="col-md-2">
                                    <select class="form-select" name="promoteur_id">
                                        <option value="">Tous les promoteurs</option>
                                        @foreach($promoteurs as $promoteur)
                                            <option value="{{ $promoteur->id }}" {{ ($filters['promoteur_id'] ?? '') == $promoteur->id ? 'selected' : '' }}>
                                                {{ $promoteur->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" name="demande_id">
                                        <option value="">Toutes les demandes</option>
                                        @foreach($demandes as $demande)
                                            <option value="{{ $demande->id }}" {{ ($filters['demande_id'] ?? '') == $demande->id ? 'selected' : '' }}>
                                                Demande #{{ $demande->id }} - {{ $demande->evenement->titre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" name="burida_id">
                                        <option value="">Tous les buridas</option>
                                        @foreach($buridas as $burida)
                                            <option value="{{ $burida->id }}" {{ ($filters['burida_id'] ?? '') == $burida->id ? 'selected' : '' }}>
                                                {{ $burida->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="date_et_heure" placeholder="Date et heure" value="{{ $filters['date_et_heure'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="provenance" placeholder="Provenance" value="{{ $filters['provenance'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-search me-1"></i>Filtrer
                                    </button>
                                    <a href="{{ route('rdv-promoteurs.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i>Réinitialiser
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tableau -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Promoteur</th>
                                    <th>Demande</th>
                                    <th>Date et heure</th>
                                    <th>Burida</th>
                                    <th>Provenance</th>
                                    <th>Fichier</th>
                                    <th>Créé par</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rdv_promoteurs as $rdv)
                                    <tr>
                                        <td>{{ $rdv->id }}</td>
                                        <td>
                                            @if($rdv->promoteur)
                                                {{ $rdv->promoteur->nom }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rdv->demande)
                                                <a href="{{ route('demandes.show', $rdv->demande) }}" class="text-decoration-none">
                                                    Demande #{{ $rdv->demande->id }}
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $rdv->date_et_heure }}</td>
                                        <td>
                                            @if($rdv->burida)
                                                {{ $rdv->burida->nom }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rdv->provenance)
                                                <span class="badge bg-info">{{ $rdv->provenance }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rdv->fichier)
                                                <a href="{{ route('rdv-promoteurs.download', $rdv) }}" class="btn btn-sm btn-outline-primary" title="Télécharger">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">Aucun fichier</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rdv->createdBy)
                                                {{ $rdv->createdBy->nom }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('rdv-promoteurs.show', $rdv) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('rdv-promoteurs.edit', $rdv) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('rdv-promoteurs.destroy', $rdv) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Aucun rendez-vous trouvé</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $rdv_promoteurs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
