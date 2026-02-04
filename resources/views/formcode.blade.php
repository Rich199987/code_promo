@extends('layouts')

@section('title', 'Obtenir un code promo')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Obtenir un code promo</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Demandez votre code promo personnalisé</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Obtenez un code promo unique valable pour 1 à 3 utilisations maximum chez nos partenaires. 
                        Veuillez remplir ce formulaire pour recevoir votre ticket personnalisé avec QR code.
                    </p>
                    
                    <form method="POST" action="{{ route('formcode') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">Prénom</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}">
                                @error('first_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Nom</label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}">
                                @error('last_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Date de naissance</label>
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                            @error('birth_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="profile" class="form-label">Profil</label>
                            <select class="form-select @error('profile') is-invalid @enderror" id="profile" name="profile">
                                <option value="" selected disabled>-- Sélectionnez votre profil --</option>
                                <option value="etudiant" {{ old('profile') == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                                <option value="professionnel" {{ old('profile') == 'professionnel' ? 'selected' : '' }}>Professionnel</option>
                                <option value="autre" {{ old('profile') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('profile')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="location" class="form-label">Localisation</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}">
                            @error('location')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        <div class="form-text text-muted mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Ces informations sont nécessaires pour générer votre ticket personnalisé. Elles seront traitées conformément à notre politique de confidentialité.
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Demander un code promo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">À savoir sur nos codes promo</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6><i class="fas fa-ticket-alt text-primary me-2"></i>Usage limité</h6>
                        <p class="small">Chaque code est à usage unique ou limité (1-3 utilisations maximum).</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-qrcode text-primary me-2"></i>Ticket QR code</h6>
                        <p class="small">Votre code promo sera délivré sous forme de ticket avec QR code à présenter chez nos partenaires.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-calendar-alt text-primary me-2"></i>Durée de validité</h6>
                        <p class="small">Chaque code a une date d'expiration indiquée sur le ticket.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-info-circle text-primary me-2"></i>Alternative</h6>
                        <p class="small">Préférez un accès illimité à toutes les réductions ? Optez pour notre carte de fidélité !</p>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('formcarte') }}" class="btn btn-outline-primary">
                            <i class="fas fa-id-card me-2"></i>Carte de fidélité (1000F)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection