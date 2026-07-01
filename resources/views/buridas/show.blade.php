@include('layouts.header')
@include('layouts.menu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-user me-2"></i>{{ $title }}
                    </h4>
                    <div>
                        <a href="{{ route('buridas.edit', $burida) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit me-1"></i>Modifier
                        </a>
                        <a href="{{ route('buridas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">ID :</th>
                                    <td>{{ $burida->id }}</td>
                                </tr>
                                <tr>
                                    <th>Nom :</th>
                                    <td>{{ $burida->nom }}</td>
                                </tr>
                                <tr>
                                    <th>Prénoms :</th>
                                    <td>{{ $burida->prenoms }}</td>
                                </tr>
                                <tr>
                                    <th>Email :</th>
                                    <td>{{ $burida->email }}</td>
                                </tr>
                                <tr>
                                    <th>Téléphone :</th>
                                    <td>{{ $burida->mobile }}</td>
                                </tr>
                                <tr>
                                    <th>Ville :</th>
                                    <td>
                                        @if($burida->ville)
                                            {{ $burida->ville->nom }}
                                        @else
                                            <span class="text-muted">Non renseigné</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Rôle :</th>
                                    <td>
                                        @if($burida->role == 1)
                                            <span class="badge bg-primary">Admin</span>
                                        @else
                                            <span class="badge bg-info">Manager</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Statut :</th>
                                    <td>
                                        @if($burida->statut == 1)
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-danger">Inactif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Créé par :</th>
                                    <td>
                                        @if($burida->created_by)
                                            {{ \App\Models\Burida::find($burida->created_by)->nom ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Date création :</th>
                                    <td>{{ $burida->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Dernière modification :</th>
                                    <td>{{ $burida->updated_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-cogs me-2"></i>Actions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('buridas.edit', $burida) }}" class="btn btn-warning">
                                            <i class="fas fa-edit me-1"></i>Modifier
                                        </a>
                                        @if($burida->id !== Auth::id())
                                            <form action="{{ route('buridas.destroy', $burida) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-trash me-1"></i>Supprimer
                                                </button>
                                            </form>
                                        @endif
                                    </div>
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
