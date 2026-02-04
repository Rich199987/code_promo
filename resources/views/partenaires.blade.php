@extends('layout')

@section('title', 'Nos Partenaires')

@section('content')
<div class="container py-4">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Nos Partenaires</h1>
        <p class="lead">
            Découvrez les entreprises partenaires qui vous proposent des offres exclusives sur leurs produits et services.
        </p>
    </div>
    
    <div class="row mb-5">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h4 mb-4">Nos partenaires privilégiés</h2>
                    <p>
                        Code_Promo collabore avec des entrepreneurs de divers secteurs pour vous offrir une large gamme de produits et services à prix réduits. 
                        Nos partenaires sont sélectionnés pour la qualité de leurs offres et leur engagement envers la satisfaction client.
                    </p>
                    
                    <div class="mt-4">
                        <h3 class="h5 mb-3">Catégories de partenaires :</h3>
                        <div class="row g-3">
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-utensils text-primary me-2"></i>
                                    <span>Restauration</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-tshirt text-primary me-2"></i>
                                    <span>Mode & Beauté</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-laptop text-primary me-2"></i>
                                    <span>Technologie</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-home text-primary me-2"></i>
                                    <span>Maison & Déco</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-graduation-cap text-primary me-2"></i>
                                    <span>Éducation</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-heartbeat text-primary me-2"></i>
                                    <span>Santé & Bien-être</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent text-center">
                    <a href="{{ route('products') }}" class="btn btn-outline-primary">Voir les produits des partenaires</a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h4 mb-4">Services aux partenaires</h2>
                    <p>
                        Code_Promo offre aux entrepreneurs des outils puissants pour augmenter leur visibilité, attirer de nouveaux clients et fidéliser leur clientèle existante.
                    </p>
                    
                    <div class="mt-4">
                        <div class="mb-3">
                            <h5><i class="fas fa-bullhorn text-primary me-2"></i>Marketing d'influence</h5>
                            <p class="small">
                                Notre plateforme propose des campagnes marketing ciblées avec des influenceurs sélectionnés pour promouvoir efficacement vos produits.
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h5><i class="fas fa-percent text-primary me-2"></i>Système de codes promotionnels</h5>
                            <p class="small">
                                Créez des offres spéciales avec des codes promo à usage limité que nos clients peuvent utiliser dans votre commerce.
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h5><i class="fas fa-chart-line text-primary me-2"></i>Analytiques détaillées</h5>
                            <p class="small">
                                Suivez l'efficacité de vos promotions grâce à nos outils d'analyse et ajustez vos stratégies en conséquence.
                            </p>
                        </div>
                        
                        <div>
                            <h5><i class="fas fa-graduation-cap text-primary me-2"></i>Service de mentorat</h5>
                            <p class="small">
                                Bénéficiez des conseils d'experts en marketing, finance et stratégie d'entreprise pour développer votre activité.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent text-center">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#partnerContactModal">
                        Devenir partenaire
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    @if ($featuredPartners)
    <section class="featured-partners mb-5">
        <h2 class="text-center mb-4">Partenaires à l'honneur</h2>
        <div class="row g-4">
            @foreach ($featuredPartners as $partner)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header text-center bg-light">
                        <div class="partner-icon mb-2">
                            <i class="fas fa-store fa-2x"></i>
                        </div>
                        <h5 class="card-title">{{ $partner->business_name }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">{{ Str::limit($partner->business_description, 150) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-info">{{ ucfirst($partner->category) }}</span>
                            <span class="small text-muted">{{ $partner->products->count() }} produits</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent text-center">
                        <a href="{{ route('products', ['partner_id' => $partner->id]) }}" class="btn btn-sm btn-outline-primary">Voir les offres</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
    
    <div class="text-center mt-5">
        <h2 class="mb-4">Vous êtes entrepreneur ?</h2>
        <p class="lead mb-4">
            Rejoignez notre réseau de partenaires et bénéficiez de nos services pour développer votre activité.
        </p>
        <button type="button" class="btn btn-lg btn-primary" data-bs-toggle="modal" data-bs-target="#partnerContactModal">
            <i class="fas fa-handshake me-2"></i>Devenir partenaire
        </button>
    </div>
</div>

<!-- Modal Contact Partenaire -->
<div class="modal fade" id="partnerContactModal" tabindex="-1" aria-labelledby="partnerContactModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="partnerContactModalLabel">Devenir partenaire</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>
                    Laissez-nous vos coordonnées et un membre de notre équipe vous contactera pour discuter des avantages de notre partenariat.
                </p>
                <form>
                    <div class="mb-3">
                        <label for="businessName" class="form-label">Nom de l'entreprise</label>
                        <input type="text" class="form-control" id="businessName" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactName" class="form-label">Nom du contact</label>
                        <input type="text" class="form-control" id="contactName" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="contactEmail" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactPhone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control" id="contactPhone" required>
                    </div>
                    <div class="mb-3">
                        <label for="businessCategory" class="form-label">Catégorie d'activité</label>
                        <select class="form-select" id="businessCategory" required>
                            <option value="" selected disabled>Choisir une catégorie</option>
                            <option value="retail">Commerce de détail</option>
                            <option value="food">Restauration</option>
                            <option value="tech">Technologie</option>
                            <option value="fashion">Mode</option>
                            <option value="health">Santé</option>
                            <option value="education">Éducation</option>
                            <option value="services">Services</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message (facultatif)</label>
                        <textarea class="form-control" id="message" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary">Envoyer</button>
            </div>
        </div>
    </div>
</div>
@endsection