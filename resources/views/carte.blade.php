@extends('layout')

@section('title', 'Carte de Fidélité')

@section('content')
<div class="container py-5">
  <div class="row">
    <div class="col-lg-10 mx-auto">
      <div class="card shadow-lg border-0 rounded-lg">
        <div class="card-header bg-primary text-white">
          <h3 class="text-center mb-0">Votre Carte de Fidélité Code_Promo</h3>
        </div>
        <div class="card-body">
          @if ($card)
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
                  <h5 class="card-title">Votre carte de fidélité</h5>
                  <p class="card-text">
                    Félicitations pour votre nouvelle carte de fidélité Code_Promo ! Votre carte vous donne accès à :
                  </p>
                  <ul>
                    <li>Des offres exclusives réservées aux membres</li>
                    <li>Des remises spéciales chez tous nos partenaires</li>
                    <li>Un accès prioritaire à nos événements</li>
                    <li>Des points bonus sur chaque achat avec un code promo</li>
                  </ul>
                </div>
              </div>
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
          @else
          <div class="alert alert-warning text-center">
            <strong>Aucune carte de fidélité trouvée.</strong> Veuillez en créer une pour accéder à vos avantages.
          </div>
          @endif
        </div>
        <div class="card-footer text-center py-3">
          <p class="text-muted mb-0">Cette carte est personnelle et non transférable.</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('extra_js')
<script>
  function shareCard() {
    // Vérifier si l'API Web Share est disponible
    if (navigator.share) {
      navigator.share({
        title: 'Ma Carte de Fidélité Code_Promo',
        text: 'Voici ma carte de fidélité pour Code_Promo : {{ $card->card_number ?? '' }}',
        url: window.location.href,
      })
      .then(() => console.log('Partage réussi'))
      .catch((error) => console.log('Erreur lors du partage', error));
    } else {
      // Fallback pour les navigateurs qui ne supportent pas l'API
      alert('Numéro de carte à partager : {{ $card->card_number ?? '' }}');
      
      // Copier dans le presse-papier
      const cardNumber = '{{ $card->card_number ?? '' }}';
      if (navigator.clipboard) {
        navigator.clipboard.writeText(cardNumber)
          .then(() => {
            alert('Numéro de carte copié dans le presse-papier : ' + cardNumber);
          })
          .catch(err => {
            console.error('Impossible de copier: ', err);
          });
      } else {
        alert('Votre navigateur ne supporte pas la copie dans le presse-papier.');
      }
    }
  }
</script>
@endsection