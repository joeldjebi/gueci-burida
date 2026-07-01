@include('layouts.header')
@include('layouts.menu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-users me-2"></i>{{ $title }}
                    </h4>
                    <a href="{{ route('buridas.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Nouvel utilisateur
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('buridas.index') }}" class="row g-3">
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="nom" placeholder="Nom" value="{{ $filters['nom'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="prenoms" placeholder="Prénoms" value="{{ $filters['prenoms'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <input type="email" class="form-control" name="email" placeholder="Email" value="{{ $filters['email'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="mobile" placeholder="Téléphone" value="{{ $filters['mobile'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" name="role">
                                        <option value="">Tous les rôles</option>
                                        <option value="1" {{ ($filters['role'] ?? '') == '1' ? 'selected' : '' }}>Admin</option>
                                        <option value="2" {{ ($filters['role'] ?? '') == '2' ? 'selected' : '' }}>Manager</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" name="statut">
                                        <option value="">Tous les statuts</option>
                                        <option value="1" {{ ($filters['statut'] ?? '') == '1' ? 'selected' : '' }}>Actif</option>
                                        <option value="0" {{ ($filters['statut'] ?? '') == '0' ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" name="ville_id">
                                        <option value="">Toutes les villes</option>
                                        @foreach($villes as $ville)
                                            <option value="{{ $ville->id }}" {{ ($filters['ville_id'] ?? '') == $ville->id ? 'selected' : '' }}>
                                                {{ $ville->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-search me-1"></i>Filtrer
                                    </button>
                                    <a href="{{ route('buridas.index') }}" class="btn btn-secondary">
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
                                    <th>Nom</th>
                                    <th>Prénoms</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Rôle</th>
                                    <th>Ville</th>
                                    <th>Statut</th>
                                    <th>Date création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($buridas as $burida)
                                    <tr>
                                        <td>{{ $burida->id }}</td>
                                        <td>{{ $burida->nom }}</td>
                                        <td>{{ $burida->prenoms }}</td>
                                        <td>{{ $burida->email }}</td>
                                        <td>{{ $burida->mobile }}</td>
                                        <td>
                                            @if($burida->role == 1)
                                                <span class="badge bg-primary">Admin</span>
                                            @else
                                                <span class="badge bg-info">Manager</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($burida->ville)
                                                {{ $burida->ville->nom }}
                                            @else
                                                <span class="text-muted">Non renseigné</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($burida->statut == 1)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-danger">Inactif</span>
                                            @endif
                                        </td>
                                        <td>{{ $burida->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('buridas.show', $burida) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('buridas.edit', $burida) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($burida->id !== Auth::id())
                                                    <form action="{{ route('buridas.destroy', $burida) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">Aucun utilisateur trouvé</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $buridas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
