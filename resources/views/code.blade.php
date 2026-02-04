@extends('layout')

@section('title', 'Code Promo')

@section('extra_css')
<style>
    .promo-card {
        border: 2px dashed #17a2b8;
        transition: transform 0.3s;
    }
    .promo-card:hover {
        transform: translateY(-5px);
    }
    .copy-icon {
        cursor: pointer;
    }
    .copy-icon:hover {
        color: #17a2b8;
    }
    .discount-amount {
        font-size: 2.5rem;
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card promo-card mb-4 shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h3 class="mb-0">Code Promo</h3>
            </div>
            <div class="card-body text-center py-4">
                <div class="d-flex justify-content-center align-items-center mb-4">
                    <h1 class="display-4 mb-0 me-2">{{ $promo->code }}</h1>
                    <i class="fas fa-copy copy-icon" id="copy-code" data-bs-toggle="tooltip" title="Copier le code"></i>
                </div>
                
                <div class="mb-4">
                    @if ($is_valid)
                        <span class="badge bg-success p-2">Valide</span>
                    @else
                        <span class="badge bg-danger p-2">Non valide</span>
                    @endif
                </div>
                
                <div class="discount-info mb-4">
                    <span class="text-muted">Économisez</span>
                    <div class="discount-amount text-success">
                        @if ($promo->discount_percentage > 0)
                            -{{ $promo->discount_percentage }}%
                        @else
                            -{{ $promo->discount_amount }}€
                        @endif
                    </div>
                    <p class="text-muted mb-0">sur {{ $product->name }}</p>
                </div>
                
                <div class="validity-info mb-4">
                    <p class="mb-1">
                        <i class="fas fa-calendar-alt me-2"></i>Valable du {{ $promo->start_date->format('d/m/Y') }} au {{ $promo->end_date->format('d/m/Y') }}
                    </p>
                    @if ($promo->max_uses > 0)
                    <p class="mb-0">
                        <i class="fas fa-user-check me-2"></i>{{ $promo->current_uses }}/{{ $promo->max_uses }} utilisations
                    </p>
                    @endif
                </div>
                
                @if (!$is_valid)
                <div class="alert alert-warning mb-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ $message }}
                </div>
                @endif
                
                <div class="product-info p-3 bg-dark-subtle rounded mb-4">
                    <h5>{{ $product->name }}</h5>
                    <p class="mb-1">{{ $product->description }}</p>
                    <div class="price-info mt-2">
                        <span class="h5 me-2">{{ number_format($product->price - $promo->getDiscount($product->price), 2) }}€</span>
                        <span class="text-muted text-decoration-line-through">{{ number_format($product->price, 2) }}€</span>
                    </div>
                </div>
                
                <div class="entrepreneur-info mb-4">
                    <p class="mb-0"><i class="fas fa-store me-2"></i>Offert par <strong>{{ $entrepreneur->business_name }}</strong></p>
                </div>
                
                <div class="d-grid gap-2 col-md-8 mx-auto">
                    <button class="btn btn-primary btn-lg" id="use-promo-btn" @if (!$is_valid) disabled @endif>
                        <i class="fas fa-tag me-2"></i>Utiliser ce code promo
                    </button>
                    <a href="{{ route('search') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-search me-2"></i>Voir d'autres offres
                    </a>
                </div>
            </div>
        </div>

        <!-- How to use -->
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">Comment utiliser ce code promo</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <div class="h1 text-primary mb-2">
                            <i class="fas fa-copy"></i>
                        </div>
                        <h5>1. Copiez le code</h5>
                        <p class="small">Cliquez sur l'icône pour copier le code promo</p>
                    </div>
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <div class="h1 text-primary mb-2">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h5>2. Passez votre commande</h5>
                        <p class="small">Rendez-vous sur le site de l'entrepreneur et ajoutez des produits à votre panier</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="h1 text-primary mb-2">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <h5>3. Appliquez le code</h5>
                        <p class="small">Collez le code promo lors du paiement pour bénéficier de la réduction</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Use Promo Modal -->
<div class="modal fade" id="usePromoModal" tabindex="-1" aria-labelledby="usePromoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="usePromoModalLabel">Utiliser ce code promo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Pour utiliser ce code promo, rendez-vous sur le site ou la boutique de l'entrepreneur :</p>
                <div class="mb-3">
                    <strong>{{ $entrepreneur->business_name }}</strong>
                    @if ($entrepreneur->website)
                    <p class="mb-0">
                        <a href="{{ $entrepreneur->website }}" target="_blank" class="btn btn-outline-primary mt-2">
                            <i class="fas fa-external-link-alt me-2"></i>Visiter le site web
                        </a>
                    </p>
                    @endif
                </div>
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-info-circle fa-2x"></i>
                        </div>
                        <div>
                            <p class="mb-0">Utilisez le code <strong>{{ $promo->code }}</strong> lors de votre achat pour bénéficier de la réduction.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="copy-code-btn">Copier le code</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Copy code functionality
        const copyCodeBtn = document.getElementById('copy-code');
        const copyCode = () => {
            const promoCode = '{{ $promo->code }}';
            navigator.clipboard.writeText(promoCode).then(() => {
                // Update tooltip
                const tooltip = bootstrap.Tooltip.getInstance(copyCodeBtn);
                copyCodeBtn.setAttribute('data-bs-original-title', 'Copié !');
                tooltip.update();
                
                // Show tooltip
                tooltip.show();
                
                // Reset tooltip after 2 seconds
                setTimeout(() => {
                    copyCodeBtn.setAttribute('data-bs-original-title', 'Copier le code');
                    tooltip.update();
                }, 2000);
            });
        };
        
        copyCodeBtn.addEventListener('click', copyCode);
        
        // Use promo button
        const usePromoBtn = document.getElementById('use-promo-btn');
        usePromoBtn.addEventListener('click', function() {
            const modal = new bootstrap.Modal(document.getElementById('usePromoModal'));
            modal.show();
        });
        
        // Copy code from modal
        const copyCodeBtnModal = document.getElementById('copy-code-btn');
        copyCodeBtnModal.addEventListener('click', function() {
            const promoCode = '{{ $promo->code }}';
            navigator.clipboard.writeText(promoCode).then(() => {
                this.textContent = 'Copié !';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
                
                setTimeout(() => {
                    this.textContent = 'Copier le code';
                    this.classList.remove('btn-success');
                    this.classList.add('btn-primary');
                }, 2000);
            });
        });
    });
</script>
@endsection
