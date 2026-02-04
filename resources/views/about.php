{% extends "layout.html" %}

{% block content %}
<div class="container">
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-4 mb-4">À propos de Code_Promo</h1>
            <p class="lead mb-4">
                Une plateforme innovante qui aide les entrepreneurs à booster leur visibilité, 
                augmenter leurs ventes et améliorer leur réseau professionnel.
            </p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h3 mb-4">Notre mission</h2>
                    <p>
                        Code_Promo est née d'une vision simple : aider les entrepreneurs à se développer en leur proposant un accompagnement à 360°, 
                        combinant mentorat, marketing d'influence, et facilitation de la commercialisation via un système de codes 
                        promotionnels intelligents.
                    </p>
                    <p>
                        Nous croyons fermement que la croissance des entreprises passe par un mélange équilibré de visibilité, 
                        d'offres attractives et d'un réseau professionnel solide. C'est pourquoi nous avons développé une plateforme 
                        qui répond à ces trois besoins fondamentaux.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-12">
            <h2 class="h3 text-center mb-4">Nos services principaux</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 card-title">Service de Mentorat</h3>
                            <p class="card-text">
                                Coaching et accompagnement individuel ou en groupe par des experts en marketing, 
                                finance, stratégie d'entreprise, et bien plus. Nous créons des connexions qui font 
                                avancer votre business.
                            </p>
                            <ul class="list-unstyled text-start small">
                                <li><i class="fas fa-check-circle text-success me-2"></i>Coaching personnalisé</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Mise en relation avec des experts</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Suivi des performances</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-bullhorn fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 card-title">Service de Promotion</h3>
                            <p class="card-text">
                                Création de campagnes publicitaires ciblées sur les réseaux sociaux populaires, 
                                collaborations avec des influenceurs et création de contenus créatifs pour 
                                mettre en lumière vos produits et services.
                            </p>
                            <ul class="list-unstyled text-start small">
                                <li><i class="fas fa-check-circle text-success me-2"></i>Campagnes sur Facebook, Instagram, TikTok</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Collaborations avec des influenceurs</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Création de contenu créatif</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-percent fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 card-title">Codes Promotionnels</h3>
                            <p class="card-text">
                                Négociation de réductions exclusives, création de liens personnalisés et de codes promotionnels 
                                par produit ou service. Un système intelligent qui génère des revenus partagés à chaque 
                                utilisation.
                            </p>
                            <ul class="list-unstyled text-start small">
                                <li><i class="fas fa-check-circle text-success me-2"></i>Codes promo personnalisés</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Suivi des performances en temps réel</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Commission par vente réalisée</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h3 mb-4">Notre modèle économique</h2>
                    <p>
                        Chez Code_Promo, nous croyons au succès partagé. Notre modèle économique est basé sur 
                        la performance et la réussite mutuelle :
                    </p>
                    <ul>
                        <li>Commission sur ventes via codes promo (moyenne : 10% par produit vendu)</li>
                        <li>Frais de service optionnels pour les entrepreneurs (forfaits mensuels ou annuels)</li>
                        <li>Prestations de publicité et marketing d'influence facturées à la demande</li>
                        <li>Partenariats stratégiques avec des marques pour offres spéciales à fort volume</li>
                    </ul>
                    <p>
                        Ce système garantit que nous ne réussissons que lorsque vous réussissez, 
                        alignant parfaitement nos intérêts avec les vôtres.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-10 mx-auto">
            <h2 class="h3 text-center mb-4">Exemples concrets de réussite</h2>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>Produit/Service</th>
                            <th>Type de Code Promo</th>
                            <th>Avantage pour le Client</th>
                            <th>Gain pour Code_Promo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Transport GoZem</td>
                            <td>1000 codes étudiants</td>
                            <td>-20% sur 3 courses</td>
                            <td>Commission par course réalisée</td>
                        </tr>
                        <tr>
                            <td>Restaurant local</td>
                            <td>500 codes lunch</td>
                            <td>1 boisson gratuite</td>
                            <td>Commission sur les repas commandés</td>
                        </tr>
                        <tr>
                            <td>Vente de t-shirts</td>
                            <td>200 codes</td>
                            <td>-10% pour l'acheteur</td>
                            <td>Pourcentage sur chaque vente</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h2 class="h3 mb-4">Rejoignez l'aventure Code_Promo</h2>
            <p class="lead mb-4">
                Que vous soyez entrepreneur cherchant à développer votre activité ou client à la recherche 
                d'offres exclusives, Code_Promo est fait pour vous.
            </p>
            <div class="d-flex justify-content-center gap-3">
                {% if not current_user.is_authenticated %}
                <a href="{{ url_for('register') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-user-plus me-2"></i>S'inscrire gratuitement
                </a>
                {% else %}
                <a href="{{ url_for('dashboard') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-chart-line me-2"></i>Accéder à mon espace
                </a>
                {% endif %}
                <a href="#contact" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-envelope me-2"></i>Nous contacter
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-5" id="contact">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="h4 mb-0">Contactez-nous</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="h5 mb-3">Nos coordonnées</h4>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-envelope me-2"></i> contact@code-promo.com</li>
                                <li class="mb-2"><i class="fas fa-phone me-2"></i> +33 1 23 45 67 89</li>
                                <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Avenue de l'Innovation, 75001 Paris</li>
                            </ul>
                            <div class="mt-4">
                                <a href="#" class="text-decoration-none me-3 fs-5"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="text-decoration-none me-3 fs-5"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-decoration-none me-3 fs-5"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="text-decoration-none fs-5"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h4 class="h5 mb-3">Une question ? Écrivez-nous</h4>
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Votre nom">
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="Votre email">
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="3" placeholder="Votre message"></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="button" class="btn btn-primary">Envoyer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
