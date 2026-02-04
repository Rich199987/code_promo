@extends('layouts')

@section('content')
<section class="hero py-5 mb-5 rounded bg-dark-subtle shadow-sm">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Des réductions exclusives à portée de main</h1>
                <p class="lead mb-4">
                    Code_Promo vous permet d'accéder à des réductions exceptionnelles auprès de nos partenaires privilégiés.
                    Obtenez votre code promo personnalisé et économisez immédiatement sur vos achats préférés.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('formcode') }}" class="btn btn-primary">
                        <i class="fas fa-ticket-alt me-2"></i>Obtenir un code promo
                    </a>
                    <a href="{{ route('formcarte') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-id-card me-2"></i>Carte de fidélité
                    </a>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                <!-- SVG illustration -->
                <svg class="img-fluid" width="400" height="300" viewBox="0 0 600 400" xmlns="http://www.w3.org/2000/svg">
                    <!-- Code Promo SVG Illustration -->
                    <rect x="50" y="100" width="500" height="200" rx="20" ry="20" fill="#343a40" stroke="#6c757d" stroke-width="2" />
                    <rect x="80" y="130" width="440" height="140" rx="10" ry="10" fill="#495057" />
                    <text x="300" y="175" font-family="Arial" font-size="24" fill="#f8f9fa" text-anchor="middle">CODE PROMO</text>
                    <text x="300" y="215" font-family="Arial" font-size="42" fill="#17a2b8" text-anchor="middle" font-weight="bold">BIENVENUE20</text>
                    <path d="M100,300 L130,330 L160,300 L190,330 L220,300 L250,330 L280,300 L310,330 L340,300 L370,330 L400,300 L430,330 L460,300 L490,330 L520,300" fill="none" stroke="#6c757d" stroke-width="2" />
                </svg>
            </div>
        </div>
    </div>
</section>

<section class="services mb-5">
    <div class="container">
        <h2 class="text-center mb-5">Nos avantages</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-ticket-alt fa-3x text-primary"></i>
                        </div>
                        <h3 class="card-title h5">Codes promo à usage limité</h3>
                        <p class="card-text">
                            Obtenez des codes promo uniques valables pour 1 à 3 utilisations maximum chez nos partenaires. Présentez simplement votre ticket avec QR code lors de votre achat.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-center">
                        <a href="{{ route('formcode') }}" class="btn btn-sm btn-outline-primary">Obtenir un code</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-id-card fa-3x text-primary"></i>
                        </div>
                        <h3 class="card-title h5">Carte de fidélité</h3>
                        <p class="card-text">
                            Pour seulement 1000F, obtenez une carte de fidélité vous permettant d'accéder à tous les avantages sans avoir besoin d'un code promo. Économisez sur tous vos achats !
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-center">
                        <a href="{{ route('formcarte') }}" class="btn btn-sm btn-outline-primary">S'abonner</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-store fa-3x text-primary"></i>
                        </div>
                        <h3 class="card-title h5">Produits partenaires</h3>
                        <p class="card-text">
                            Découvrez les produits et services de qualité proposés par nos partenaires et bénéficiez de réductions exclusives sur vos achats préférés.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-center">
                        <a href="{{ route('produits') }}" class="btn btn-sm btn-outline-primary">Voir les produits</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="how-it-works mb-5"><section class="cta py-5 bg-primary text-white rounded shadow-sm mb-5">
    <div class="container">er">
        <h2 class="text-center mb-5">Comment ça fonctionne ?</h2>êt à économiser sur vos achats ?</h2>
        <div class="row g-4 justify-content-center">ou souscrivez à notre carte de fidélité pour des avantages permanents.</p>
            <div class="col-md-3">ter">
                <div class="step text-center">mcode') }}" class="btn btn-light">Obtenir un code promo</a>
                    <div class="step-icon mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;"> class="btn btn-outline-light">Carte de fidélité (1000F)</a>
                        <i class="fas fa-search fa-2x"></i>
                    </div>
                    <h4 class="h5">1. Parcourez les offres</h4>
                    <p class="small">Explorez notre sélection de produits et services proposés par nos partenaires.</p>
                </div>            </div>            <div class="col-md-3">                <div class="step text-center">                    <div class="step-icon mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">                        <i class="fas fa-ticket-alt fa-2x"></i>                    </div>                    <h4 class="h5">2. Obtenez votre code</h4>                    <p class="small">Demandez un code promo unique valable pour 1 à 3 utilisations maximum.</p>                </div>            </div>            <div class="col-md-3">                <div class="step text-center">                    <div class="step-icon mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">                        <i class="fas fa-qrcode fa-2x"></i>                    </div>                    <h4 class="h5">3. Présentez le ticket</h4>                    <p class="small">Montrez votre ticket avec code QR lors de votre achat chez le partenaire.</p>                </div>            </div>            <div class="col-md-3">                <div class="step text-center">                    <div class="step-icon mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">                        <i class="fas fa-percentage fa-2x"></i>                    </div>                    <h4 class="h5">4. Économisez</h4>                    <p class="small">Profitez de réductions immédiates sur vos achats préférés.</p>                </div>            </div>        </div>    </div></section><section class="cta py-5 bg-primary text-white rounded shadow-sm mb-5">    <div class="container text-center">        <h2 class="mb-3">Prêt à économiser sur vos achats ?</h2>        <p class="lead mb-4">Accédez à des réductions exclusives ou souscrivez à notre carte de fidélité pour des avantages permanents.</p>        <div class="d-flex gap-3 justify-content-center">            <a href="{{ route('formcode') }}" class="btn btn-light">Obtenir un code promo</a>            <a href="{{ route('formcarte') }}" class="btn btn-outline-light">Carte de fidélité (1000F)</a>        </div>    </div></section>@endsection