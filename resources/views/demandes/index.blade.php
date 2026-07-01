@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3>Liste des Demandes</h3>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('demandes.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Recherche</label>
                    <input type="text" class="form-control" id="search" name="search"
                           value="{{ request('search') }}" placeholder="Titre de l'événement...">
                </div>
                <div class="col-md-2">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="valide_aproci" {{ request('statut') == 'valide_aproci' ? 'selected' : '' }}>Validé APROCI</option>
                        <option value="valide_police" {{ request('statut') == 'valide_police' ? 'selected' : '' }}>Validé Police</option>
                        <option value="refuse" {{ request('statut') == 'refuse' ? 'selected' : '' }}>Refusé</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="date_debut" class="form-label">Date début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut"
                           value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-2">
                    <label for="date_fin" class="form-label">Date fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin"
                           value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-grid gap-2 d-flex w-100">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-search me-2"></i>Filtrer
                        </button>
                        <a href="{{ route('demandes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Réinitialiser
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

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

    <div class="card">
        <div class="card-body">
            @if($demandes->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h4>Aucune demande trouvée</h4>
                    <p class="text-muted">Commencez par créer votre première demande</p>
                    <a href="{{ route('demandes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle Demande
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Événement</th>
                                <th>Contenu</th>
                                <th>Statut APROCI</th>
                                <th>Statut Police</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($demandes as $demande)
                                <tr>
                                    <td>{{ $demande->evenement->titre }}</td>
                                    <td>
                                        @php
                                            $contenu = json_decode($demande->contenu, true);
                                        @endphp
                                        <ul class="mb-0 small">
                                            <li><strong>Genre :</strong> {{ $contenu['genre'] ?? '-' }}</li>
                                            <li><strong>Artistes :</strong> {{ isset($contenu['artistes']) ? implode(', ', $contenu['artistes']) : '-' }}</li>
                                            <li><strong>Date :</strong> {{ $contenu['date_debut'] ?? '-' }} @if(!empty($contenu['date_fin']) && $contenu['date_fin'] !== $contenu['date_debut']) au {{ $contenu['date_fin'] }} @endif</li>
                                            <li><strong>Lieu :</strong> {{ $contenu['lieu'] ?? '-' }}</li>
                                            <li><strong>Catégories :</strong>
                                                @if(isset($contenu['categories_billets']))
                                                    @if(is_array($contenu['categories_billets']) && isset($contenu['categories_billets'][0]['nom']))
                                                        {{ implode(', ', array_map(function($cat) { return $cat['nom'] . ' (' . $cat['tarif'] . ' FCFA)'; }, $contenu['categories_billets'])) }}
                                                    @else
                                                        {{ implode(', ', $contenu['categories_billets']) }}
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </li>
                                            <li><strong>Tarifs :</strong>
                                                @php
                                                    $tarifs = [];
                                                    if(!empty($contenu['tarif_vvip'])) $tarifs[] = 'VVIP: '.$contenu['tarif_vvip'].' FCFA';
                                                    if(!empty($contenu['tarif_vip'])) $tarifs[] = 'VIP: '.$contenu['tarif_vip'].' FCFA';
                                                    if(!empty($contenu['tarif_premium'])) $tarifs[] = 'Premium: '.$contenu['tarif_premium'].' FCFA';
                                                    if(!empty($contenu['tarif_hospitalite'])) $tarifs[] = 'Hospitalité: '.$contenu['tarif_hospitalite'].' FCFA';
                                                    if(!empty($contenu['tarif_grand_public'])) $tarifs[] = 'Grand public: '.$contenu['tarif_grand_public'].' FCFA';
                                                    if(!empty($contenu['tarif_autre'])) $tarifs[] = 'Autre: '.$contenu['tarif_autre'].' FCFA';
                                                @endphp
                                                {{ $tarifs ? implode(' | ', $tarifs) : '-' }}
                                            </li>
                                        </ul>
                                    </td>
                                    <td>
                                        @switch($demande->statut)
                                            @case('en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('valide_aproci')
                                                <span class="badge bg-info">Validé</span>
                                                @break
                                            @case('refuse')
                                                <span class="badge bg-danger">Refusé</span>
                                                <button type="button"
                                                        class="btn btn-sm btn-link text-danger p-0 ms-2"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#motifRefusModal{{ $demande->id }}"
                                                        title="Voir le motif du refus">
                                                    <i class="fas fa-info-circle"></i>
                                                </button>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        @switch($demande->statut_police)
                                            @case('en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('valide_police')
                                                <span class="badge bg-success">Validé par la Police</span>
                                                @break
                                            @case('refuse')
                                                <span class="badge bg-danger">Refusé</span>
                                                <button type="button"
                                                        class="btn btn-sm btn-link text-danger p-0 ms-2"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#motifRefusPoliceModal{{ $demande->id }}"
                                                        title="Voir le motif du refus">
                                                    <i class="fas fa-info-circle"></i>
                                                </button>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('demandes.show', $demande) }}" class="btn btn-sm btn-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-primary autorisation-btn"
                                                    title="Créer une autorisation"
                                                    data-demande-id="{{ $demande->id }}"
                                                    data-demande-titre="{{ $demande->evenement->titre }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#autorisationModal">
                                                <i class="fas fa-file-signature"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal de confirmation de suppression -->
                                <div class="modal fade" id="deleteModal{{ $demande->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $demande->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $demande->id }}">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                    Confirmation de suppression
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center mb-3">
                                                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                                    <h5>Êtes-vous sûr de vouloir supprimer cette demande ?</h5>
                                                    <p class="text-muted">Cette action est irréversible.</p>
                                                </div>
                                                <div class="alert alert-warning">
                                                    <i class="fas fa-exclamation-circle me-2"></i>
                                                    <strong>Attention :</strong> La suppression de cette demande est définitive.
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-2"></i>Annuler
                                                </button>
                                                <form action="{{ route('demandes.destroy', $demande) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-trash me-2"></i>Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal de création de notification -->
                                <div class="modal fade" id="notificationModal{{ $demande->id }}" tabindex="-1" aria-labelledby="notificationModalLabel{{ $demande->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title" id="notificationModalLabel{{ $demande->id }}">
                                                    <i class="fas fa-bell me-2"></i>
                                                    Valider la demande
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('demandes.notification', $demande) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="statut" class="form-label">Statut</label>
                                                        <select class="form-select" id="statut" name="statut" required>
                                                            <option value="en_attente">En attente</option>
                                                            <option value="valide_police">Validé</option>
                                                            <option value="refuse">Refusé</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3" id="refusFields" style="display: none;">
                                                        <div class="mb-3">
                                                            <label for="motif_refus" class="form-label">Motif du refus</label>
                                                            <textarea class="form-control" id="motif_refus" name="motif_refus" rows="3"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="fas fa-times me-2"></i>Annuler
                                                    </button>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-bell me-2"></i>Valider la demande
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal pour le motif de refus APROCI -->
                                <div class="modal fade" id="motifRefusModal{{ $demande->id }}" tabindex="-1" aria-labelledby="motifRefusModalLabel{{ $demande->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="motifRefusModalLabel{{ $demande->id }}">
                                                    <i class="fas fa-exclamation-circle me-2"></i>
                                                    Motif du refus APROCI
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                @if($demande->motif_refus)
                                                    <div class="alert alert-danger">
                                                        <i class="fas fa-info-circle me-2"></i>
                                                        <strong>Motif du refus :</strong>
                                                    </div>
                                                    <p class="mb-0">{{ $demande->motif_refus }}</p>
                                                @else
                                                    <div class="alert alert-warning">
                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                        <strong>Information :</strong> Aucun motif de refus n'a été spécifié.
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-2"></i>Fermer
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal pour le motif de refus Police -->
                                <div class="modal fade" id="motifRefusPoliceModal{{ $demande->id }}" tabindex="-1" aria-labelledby="motifRefusPoliceModalLabel{{ $demande->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="motifRefusPoliceModalLabel{{ $demande->id }}">
                                                    <i class="fas fa-exclamation-circle me-2"></i>
                                                    Motif du refus Police
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                @if($demande->motif_refus_police)
                                                    <div class="alert alert-danger">
                                                        <i class="fas fa-info-circle me-2"></i>
                                                        <strong>Motif du refus :</strong>
                                                    </div>
                                                    <p class="mb-0">{{ $demande->motif_refus_police }}</p>
                                                @else
                                                    <div class="alert alert-warning">
                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                        <strong>Information :</strong> Aucun motif de refus n'a été spécifié.
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-2"></i>Fermer
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $demandes->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal d'autorisation -->
<div class="modal fade" id="autorisationModal" tabindex="-1" aria-labelledby="autorisationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="autorisationModalLabel">
                    <i class="fas fa-file-signature me-2"></i>
                    Créer une autorisation
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="autorisationForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="demande_titre" class="form-label">Demande</label>
                        <input type="text" class="form-control" id="demande_titre" readonly>
                        <input type="hidden" id="demande_id" name="demande_id">
                    </div>
                    <div class="mb-3">
                        <label for="fichier" class="form-label">Fichier PDF <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('fichier') is-invalid @enderror" id="fichier" name="fichier" accept=".pdf" required>
                        <div class="form-text">Formats acceptés : PDF uniquement (max 2MB)</div>
                        <div class="invalid-feedback" id="fichier-error"></div>
                    </div>
                    <div class="mb-3">
                        <label for="commentaire" class="form-label">Commentaire</label>
                        <textarea class="form-control @error('commentaire') is-invalid @enderror" id="commentaire" name="commentaire" rows="3" placeholder="Commentaire optionnel..." maxlength="500"></textarea>
                        <div class="form-text">Maximum 500 caractères</div>
                        <div class="invalid-feedback" id="commentaire-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Annuler
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitAutorisation">
                        <i class="fas fa-save me-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de l'affichage des champs de refus dans le modal de notification
    const statutSelect = document.querySelectorAll('select[name="statut"]');
    statutSelect.forEach(select => {
        select.addEventListener('change', function() {
            const refusFields = this.closest('.modal-body').querySelector('#refusFields');
            if (this.value === 'refuse') {
                refusFields.style.display = 'block';
            } else {
                refusFields.style.display = 'none';
            }
        });
    });

    // Gestion du modal d'autorisation
    const autorisationBtns = document.querySelectorAll('.autorisation-btn');
    const autorisationModal = document.getElementById('autorisationModal');
    const demandeTitreInput = document.getElementById('demande_titre');
    const demandeIdInput = document.getElementById('demande_id');
    const autorisationForm = document.getElementById('autorisationForm');
    const submitBtn = document.getElementById('submitAutorisation');

    // Remplir le modal avec les données de la demande
    autorisationBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const demandeId = this.getAttribute('data-demande-id');
            const demandeTitre = this.getAttribute('data-demande-titre');

            demandeIdInput.value = demandeId;
            demandeTitreInput.value = demandeTitre;

            // Vérifier si une autorisation existe déjà
            checkExistingAutorisation(demandeId);
        });
    });

    // Vérifier si une autorisation existe déjà
    function checkExistingAutorisation(demandeId) {
        fetch(`/autorisations/check?demande_id=${demandeId}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    // Désactiver le bouton et afficher un message
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Autorisation déjà existante';

                    // Ajouter un message d'information
                    const infoDiv = document.createElement('div');
                    infoDiv.className = 'alert alert-info mt-3';
                    infoDiv.innerHTML = `
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Information :</strong> Une autorisation existe déjà pour cette demande.
                        <br>
                        <small>Créée par : ${data.autorisation.created_by ? data.autorisation.created_by.nom : 'N/A'}
                        le ${new Date(data.autorisation.created_at).toLocaleDateString('fr-FR')}</small>
                    `;

                    const modalBody = autorisationModal.querySelector('.modal-body');
                    const existingInfo = modalBody.querySelector('.alert-info');
                    if (existingInfo) {
                        existingInfo.remove();
                    }
                    modalBody.appendChild(infoDiv);
                } else {
                    // Réactiver le bouton
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Enregistrer';

                    // Supprimer le message d'information
                    const existingInfo = autorisationModal.querySelector('.alert-info');
                    if (existingInfo) {
                        existingInfo.remove();
                    }
                }
            })
            .catch(error => {
                console.error('Erreur lors de la vérification:', error);
            });
    }

    // Gestion de la soumission du formulaire d'autorisation
    autorisationForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Désactiver le bouton pendant l'envoi
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement...';

        const formData = new FormData(this);

        fetch('{{ route("autorisations.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Afficher un message de succès
                showAlert('success', data.message);

                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(autorisationModal);
                modal.hide();

                // Réinitialiser le formulaire
                autorisationForm.reset();

                // Recharger la page après un délai
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                // Afficher les erreurs
                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        const input = document.getElementById(field);
                        const errorDiv = document.getElementById(field + '-error');
                        if (input && errorDiv) {
                            input.classList.add('is-invalid');
                            errorDiv.textContent = data.errors[field][0];
                        }
                    });
                } else {
                    showAlert('danger', data.message || 'Une erreur est survenue');
                }

                // Réactiver le bouton
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Enregistrer';
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showAlert('danger', 'Une erreur est survenue lors de l\'enregistrement');

            // Réactiver le bouton
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Enregistrer';
        });
    });

    // Fonction pour afficher les alertes
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

        const container = document.querySelector('.container');
        container.insertBefore(alertDiv, container.firstChild);

        // Auto-suppression après 5 secondes
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

    // Réinitialiser le formulaire quand le modal se ferme
    autorisationModal.addEventListener('hidden.bs.modal', function() {
        autorisationForm.reset();
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Enregistrer';

        // Supprimer les classes d'erreur
        const inputs = autorisationForm.querySelectorAll('.is-invalid');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
        });

        // Supprimer le message d'information
        const existingInfo = autorisationModal.querySelector('.alert-info');
        if (existingInfo) {
            existingInfo.remove();
        }
    });
});
</script>
@endpush

@include('layouts.footer')
