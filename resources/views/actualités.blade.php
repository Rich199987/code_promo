{% extends "layout.html" %}

{% block title %}Actualités{% endblock %}

{% block content %}
<div class="container py-4">
    <h1 class="mb-4">Actualités et offres spéciales</h1>
    
    <div class="row mb-5">
        <div class="col-md-8">
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle me-2"></i>
                Découvrez les dernières offres de nos partenaires et les produits du moment à prix réduits !
            </div>
            
            <div class="latest-news mb-4">
                {% if news_items %}
                <div class="row g-4">
                    {% for news in news_items %}
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">{{ news.title }}</h5>
                                <small class="text-muted">{{ news.date.strftime('%d/%m/%Y') }}</small>
                            </div>
                            <div class="card-body">
                                <p class="card-text">{{ news.content|truncate(150) }}</p>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ url_for('view_news', id=news.id) }}" class="btn btn-sm btn-outline-primary">Lire la suite</a>
                            </div>
                        </div>
                    </div>
                    {% endfor %}
                </div>
                {% else %}
                <div class="alert alert-secondary">
                    <i class="fas fa-newspaper me-2"></i>
                    Aucune actualité disponible pour le moment. Revenez bientôt !
                </div>
                {% endif %}
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Produits à la une</h5>
                </div>
                <div class="card-body p-0">
                    {% if featured_products %}
                    <ul class="list-group list-group-flush">
                        {% for product in featured_products %}
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ product.name }}</h6>
                                    <small class="text-muted">{{ product.entrepreneur.business_name }}</small>
                                </div>
                                <a href="{{ url_for('products', product_id=product.id) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                            </div>
                        </li>
                        {% endfor %}
                    </ul>
                    {% else %}
                    <div class="p-3 text-center">
                        <p class="mb-0">Aucun produit à la une pour le moment.</p>
                    </div>
                    {% endif %}
                </div>
                <div class="card-footer bg-transparent text-center">
                    <a href="{{ url_for('products') }}" class="btn btn-sm btn-outline-primary">Tous les produits</a>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Accès rapide</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="{{ url_for('request_promo_code') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark">
                            <span><i class="fas fa-ticket-alt text-primary me-2"></i> Obtenir un code promo</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="{{ url_for('loyalty_card') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark">
                            <span><i class="fas fa-id-card text-primary me-2"></i> Carte de fidélité</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="{{ url_for('partners') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark">
                            <span><i class="fas fa-handshake text-primary me-2"></i> Nos partenaires</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="{{ url_for('search') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark">
                            <span><i class="fas fa-search text-primary me-2"></i> Rechercher</span>
                            <i class="fas fa-chevron-right small"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <section class="promotional-products mb-5">
        <h2 class="mb-4">Produits promotionnels</h2>
        
        {% if promo_products %}
        <div class="row g-4">
            {% for product in promo_products %}
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">{{ product.name }}</h5>
                        <small class="text-muted">Par {{ product.entrepreneur.business_name }}</small>
                    </div>
                    <div class="card-body">
                        <p class="card-text">{{ product.description|truncate(120) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">{{ product.price }} €</span>
                                {% if product.original_price %}
                                <span class="text-muted text-decoration-line-through ms-2">{{ product.original_price }} €</span>
                                {% endif %}
                            </div>
                            <span class="badge bg-danger">Promotion</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-between">
                        <a href="{{ url_for('request_promo_code', product_id=product.id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-ticket-alt me-1"></i>Code promo
                        </a>
                        <a href="{{ url_for('loyalty_card_discount', product_id=product.id) }}" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-id-card me-1"></i>Utiliser fidélité
                        </a>
                    </div>
                </div>
            </div>
            {% endfor %}
        </div>
        {% else %}
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Aucun produit promotionnel n'est disponible pour le moment. Revenez bientôt !
        </div>
        {% endif %}
    </section>
    
    <div class="text-center mt-5">
        <div class="card shadow-sm p-4 bg-light">
            <h3 class="h4 mb-3">Restez informé des dernières offres</h3>
            <p class="mb-4">Inscrivez-vous à notre newsletter pour recevoir en avant-première les meilleures promotions de nos partenaires.</p>
            
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <form class="d-flex">
                        <input type="email" class="form-control me-2" placeholder="Votre adresse email">
                        <button type="submit" class="btn btn-primary">S'abonner</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}