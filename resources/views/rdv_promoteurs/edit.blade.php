@include('layouts.header')
@include('layouts.menu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>{{ $title }}
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('rdv-promoteurs.update', $rdv_promoteur) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="promoteur_id" class="form-label">Promoteur <span class="text-danger">*</span></label>
                                    <select class="form-select @error('promoteur_id') is-invalid @enderror" id="promoteur_id" name="promoteur_id" required>
                                        <option value="">Sélectionner un promoteur</option>
                                        @foreach($promoteurs as $promoteur)
                                            <option value="{{ $promoteur->id }}" {{ (old('promoteur_id', $rdv_promoteur->promoteur_id) == $promoteur->id) ? 'selected' : '' }}>
                                                {{ $promoteur->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('promoteur_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="demande_id" class="form-label">Demande <span class="text-danger">*</span></label>
                                    <select class="form-select @error('demande_id') is-invalid @enderror" id="demande_id" name="demande_id" required>
                                        <option value="">Sélectionner une demande</option>
                                        @foreach($demandes as $demande)
                                            <option value="{{ $demande->id }}" {{ (old('demande_id', $rdv_promoteur->demande_id) == $demande->id) ? 'selected' : '' }}>
                                                Demande #{{ $demande->id }} - {{ $demande->evenement->titre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('demande_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="burida_id" class="form-label">Burida</label>
                                    <select class="form-select @error('burida_id') is-invalid @enderror" id="burida_id" name="burida_id">
                                        <option value="">Sélectionner un burida</option>
                                        @foreach($buridas as $burida)
                                            <option value="{{ $burida->id }}" {{ (old('burida_id', $rdv_promoteur->burida_id) == $burida->id) ? 'selected' : '' }}>
                                                {{ $burida->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('burida_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_et_heure" class="form-label">Date et heure <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('date_et_heure') is-invalid @enderror" id="date_et_heure" name="date_et_heure" value="{{ old('date_et_heure', $rdv_promoteur->date_et_heure) }}" placeholder="Ex: 15/12/2024 à 14h30" required>
                                    @error('date_et_heure')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="provenance" class="form-label">Provenance</label>
                                    <input type="text" class="form-control @error('provenance') is-invalid @enderror" id="provenance" name="provenance" value="{{ old('provenance', $rdv_promoteur->provenance) }}" placeholder="Ex: Site web, Téléphone, etc.">
                                    @error('provenance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fichier" class="form-label">Fichier</label>
                                    @if($rdv_promoteur->fichier)
                                        <div class="mb-2">
                                            <strong>Fichier actuel :</strong>
                                            <a href="{{ route('rdv-promoteurs.download', $rdv_promoteur) }}" class="btn btn-sm btn-outline-primary ms-2">
                                                <i class="fas fa-download me-1"></i>Télécharger
                                            </a>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('fichier') is-invalid @enderror" id="fichier" name="fichier" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <div class="form-text">Formats acceptés : PDF, DOC, DOCX, JPG, JPEG, PNG (max 2MB). Laissez vide pour conserver le fichier actuel.</div>
                                    @error('fichier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Description du rendez-vous..." required>{{ old('description', $rdv_promoteur->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('rdv-promoteurs.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
