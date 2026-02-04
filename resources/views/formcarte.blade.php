@extends('layouts')

@section('title', 'Carte de Fidélité')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Carte de fidélité Code_Promo</h1>
    
    @if ($card)
    <!-- Affichage de la carte générée -->
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white">
                    <h3 class="text-center mb-0">Votre Carte de Fidélité Code_Promo</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Informations de carte</h5>
                                    <p class="card-text"><strong>Numéro de carte:</strong> {{ $card->card_number }}</p>
                                    <p class="card-text"><strong>Nom:</strong> {{ $card->first_name }} {{ $card->last_name }}</p>
                                    <p class="card-text"><strong>Date d'expiration:</strong> {{ $card->expiry_date->format('d/m/Y') }}</p>
                                    <p class="card-text"><strong>Statut:</strong> 
                                        @if ($card->is_active)
                                        <span class="badge bg-success">Actif</span>
                                        @else
                                        <span class="badge bg-danger">Inactif</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if ($qr_code_url)
                                <div class="text-center">
                                    <img src="{{ $qr_code_url }}" alt="QR Code de la carte de fidélité" class="img-fluid mb-3" style="max-width: 200px;">
                                    <p class="text-muted">Scannez ce QR code pour vérifier votre carte de fidélité</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Avantages de votre carte</h5>
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Votre carte de fidélité vous permet de bénéficier de 10% de réduction sur tous vos achats chez nos partenaires. Présentez simplement votre carte ou le QR code lors de votre passage en caisse.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-center">
                                @if ($pdf_url)
                                <a href="{{ $pdf_url }}" class="btn btn-primary me-2" target="_blank">
                                    <i class="fas fa-file-pdf"></i> Voir la carte PDF
                                </a>
                                <a href="{{ $pdf_url }}" class="btn btn-success me-2" download>
                                    <i class="fas fa-download"></i> Télécharger la carte
                                </a>
                                @endif
                                <button class="btn btn-info me-2" onclick="shareCard()">
                                    <i class="fas fa-share-alt"></i> Partager ma carte
                                </button>
                                <a href="{{ route('index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour à l'accueil
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center py-3">
                    <p class="text-muted mb-0">Cette carte est personnelle et non transférable.</p>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Formulaire de souscription à la carte de fidélité -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Abonnez-vous à notre carte de fidélité</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Pour seulement <strong>1000F</strong>, obtenez notre carte de fidélité et bénéficiez de réductions immédiates sur tous vos achats chez nos partenaires, sans avoir besoin de codes promo.
                    </p>
                    
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        La carte de fidélité vous donne accès aux mêmes réductions que les codes promo, mais sans limitation d'utilisation et pour tous les produits.
                    </div>
                    
                    <form method="POST" class="mt-4" action="{{ route('formcarte') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">             
                                <label for="first_name" class="form-label">Prénom</label>
                                <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}">
                                @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Nom</label>
                                <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}">
                                @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse</label>
                            <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}">
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Date de naissance</label>
                            <input type="date" name="birth_date" id="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}">
                            @error('birth_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_option" class="form-label">Option de paiement</label>
                            <select name="payment_option" id="payment_option" class="form-select @error('payment_option') is-invalid @enderror">
                                <option value="" disabled selected>Choisissez une option</option>
                                <option value="credit_card" {{ old('payment_option') == 'credit_card' ? 'selected' : '' }}>Carte de crédit</option>
                                <option value="mobile_money" {{ old('payment_option') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                            </select>
                            @error('payment_option')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-text text-muted mb-3">
                            <i class="fas fa-lock me-1"></i>
                            Vos informations personnelles sont protégées et ne seront utilisées que pour la gestion de votre carte de fidélité.
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Souscrire</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm bg-light mb-4">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <div class="card card-preview mx-auto mb-3" style="width: 85%; max-width: 280px;">
                            <div class="card-body bg-primary text-white rounded">
                                <div class="text-center mb-2">
                                    <i class="fas fa-tags fa-2x"></i>
                                    <h4 class="mt-2">Code_Promo</h4>
                                </div>
                                <h5 class="text-center">CARTE DE FIDÉLITÉ</h5>
                                <div class="text-center my-2">
                                    <i class="fas fa-user-circle fa-3x mb-2"></i>
                                    <div class="small">NOM DU TITULAIRE</div>
                                </div>
                                <div class="card-number text-center mb-2">
                                    <span class="small">N° XXXX-XXXX-XXXX-XXXX</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5>Avantages de la carte</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-light d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3"></i>
                        Accès à toutes les réductions sans limitation
                    </li>
                    <li class="list-group-item bg-light d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3"></i>
                        Tarifs préférentiels auprès de tous nos partenaires
                    </li>
                    <li class="list-group-item bg-light d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3"></i>
                        Accès prioritaire aux nouveaux produits et services
                    </li>
                    <li class="list-group-item bg-light d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3"></i>
                        Pas besoin de demander un code à chaque fois
                    </li>
                    <li class="list-group-item bg-light d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3"></i>
                        Validité permanente pour l'année entière
                    </li>
                </ul>
                <div class="card-footer bg-light text-center">
                    <span class="badge bg-primary p-2">Seulement 1000F</span>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('extra_js')
@if ($card)
<script>
  function shareCard() {
        if (navigator.share) {
      navigator.share({
        title: 'Ma Carte de Fidélité Code_Promo',
        text: 'Voici ma carte de fidélité pour Code_Promo : {{ $card->card_number }}',
        url: window.location.href,
      })
      .then(() => console.log('Partage réussi'))
      .catch((error) => console.log('Erreur lors du partage', error));
    } else {
            alert('Numéro de carte à partager : {{ $card->card_number }}');
            const cardNumber = '{{ $card->card_number }}';
      navigator.clipboard.writeText(cardNumber)
        .then(() => {
          alert('Numéro de carte copié dans le presse-papier : ' + cardNumber);
        })
        .catch(err => {
          console.error('Impossible de copier: ', err);
        });
    }
  }
</script>
@endif
@endsection