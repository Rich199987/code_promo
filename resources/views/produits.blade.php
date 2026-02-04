@extends('layout')

@section('title', 'Produits des partenaires')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Produits et services de nos partenaires</h1>
    
    <div class="row mb-4">
        <div class="col-md-8">
            <p class="lead">
                Découvrez les produits et services proposés par nos partenaires privilégiés. 
                Obtenez un code promo unique ou utilisez votre carte de fidélité pour bénéficier d'avantages exclusifs.
            </p>
        </div>
        <div class="col-md-4 text-end d-flex align-items-center justify-content-end">
            <div class="btn-group">
                <a href="{{ route('loyalty_card') }}" class="btn btn-outline-primary">
                    <i class="fas fa-id-card me-2"></i>Carte de fidélité
                </a>
                <a href="{{ route('request_promo_code') }}" class="btn btn-primary">
                    <i class="fas fa-ticket-alt me-2"></i>Obtenir un code
                </a>
            </div>
        </div>
    </div>
    
    @if ($products->isNotEmpty())
    <div class="row g-4">
        @foreach ($products as $product)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">{{ $product->name }}</h5>
                    <small class="text-muted">Par {{ $product->entrepreneur->business_name }}</small>
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $product->description }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">{{ $product->price }} €</span>
                        <span class="badge bg-info">{{ ucfirst($product->entrepreneur->category) }}</span>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex justify-content-between">
                    <a href="{{ route('request_promo_code', ['product_id' => $product->id]) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-ticket-alt me-1"></i>Code promo
                    </a>
                    <a href="{{ route('loyalty_card_discount', ['product_id' => $product->id]) }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-id-card me-1"></i>Utiliser fidélité
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>Aucun produit n'est disponible pour le moment. Revenez bientôt !
    </div>
    @endif
    
    <div class="mt-5">
        <h2 class="mb-4">Comment obtenir une réduction ?</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 bg-light">
                    <div class="card-body">
                        <h3 class="h5 mb-3"><i class="fas fa-ticket-alt text-primary me-2"></i>Code promo unique</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Valable pour 1 à 3 utilisations maximum
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Réduction immédiate à l'achat
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Ticket avec QR code à présenter au partenaire
                            </li>
                            <li>
                                <i class="fas fa-check text-success me-2"></i>
                                Gratuit, sans engagement
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('request_promo_code') }}" class="btn btn-primary">Obtenir un code promo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 bg-light">
                    <div class="card-body">
                        <h3 class="h5 mb-3"><i class="fas fa-id-card text-primary me-2"></i>Carte de fidélité</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Accès à toutes les réductions
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Pas besoin de demander un code à chaque fois
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Avantages exclusifs chez tous nos partenaires
                            </li>
                            <li>
                                <i class="fas fa-check text-success me-2"></i>
                                Seulement 1000F pour l'abonnement
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('loyalty_card') }}" class="btn btn-success">Obtenir la carte fidélité</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection