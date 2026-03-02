@extends('admin.layouts.app')

@section('style')
<style>
    :root {
        --primary: #4361ee;
        --secondary: #3f37c9;
        --success: #4cc9f0;
        --dark: #1d3557;
        --light: #f8f9fa;
        --gradient: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        --shadow: 0 10px 30px rgba(0,0,0,0.1);
        --radius: 16px;
    }
    
    body {
        font-family: 'Inter', 'Lato', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    
    .doc-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    .hero-section {
        background: var(--gradient);
        color: white;
        padding: 60px 0;
        border-radius: var(--radius);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23ffffff20"><polygon points="1000,100 1000,0 0,100"/></svg>');
        background-size: cover;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .doc-section {
        background: white;
        border-radius: var(--radius);
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: var(--shadow);
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .doc-section:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .doc-section h3 {
        color: var(--dark);
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid var(--primary);
        font-weight: 700;
        position: relative;
    }
    
    .doc-section h3::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 60px;
        height: 3px;
        background: var(--success);
    }
    
    .module-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .module-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 12px;
        padding: 30px 25px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid #e9ecef;
        position: relative;
        overflow: hidden;
    }
    
    .module-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient);
    }
    
    .module-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 35px rgba(67, 97, 238, 0.15);
        border-color: var(--primary);
    }
    
    .module-card h5 {
        color: var(--dark);
        margin-bottom: 15px;
        font-weight: 600;
        font-size: 1.3rem;
    }
    
    .module-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 24px;
        color: white;
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
    }
    
    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .feature-list li {
        padding: 8px 0;
        border-bottom: 1px solid #f1f3f4;
        position: relative;
        padding-left: 25px;
        transition: all 0.3s ease;
    }
    
    .feature-list li:hover {
        background: #f8f9ff;
        padding-left: 30px;
    }
    
    .feature-list li:before {
        content: "▸";
        position: absolute;
        left: 0;
        color: var(--primary);
        font-weight: bold;
        transition: all 0.3s ease;
    }
    
    .feature-list li:hover:before {
        transform: translateX(5px);
        color: var(--success);
    }
    
    .step-by-step {
        background: linear-gradient(135deg, #f8f9ff 0%, #eef2ff 100%);
        padding: 25px;
        border-radius: 12px;
        margin: 25px 0;
        border-left: 4px solid var(--primary);
    }
    
    .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        background: var(--gradient);
        color: white;
        border-radius: 50%;
        margin-right: 15px;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
    }
    
    .nav-tabs {
        border-bottom: 2px solid #e9ecef;
        margin-bottom: 30px;
    }
    
    .nav-tabs .nav-link {
        border: none;
        padding: 15px 25px;
        font-weight: 600;
        color: var(--dark);
        background: transparent;
        border-radius: 8px 8px 0 0;
        margin-right: 5px;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .nav-tabs .nav-link::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 3px;
        background: var(--gradient);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    
    .nav-tabs .nav-link:hover {
        color: var(--primary);
        background: rgba(67, 97, 238, 0.05);
    }
    
    .nav-tabs .nav-link.active {
        color: var(--primary);
        background: white;
        border: none;
    }
    
    .nav-tabs .nav-link.active::before {
        width: 100%;
    }
    
    .tab-content {
        background: white;
        border-radius: 0 var(--radius) var(--radius) var(--radius);
        padding: 40px;
        box-shadow: var(--shadow);
    }
    
    .support-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: var(--radius);
        padding: 30px;
        margin: 10px;
        transition: all 0.3s ease;
        border: none;
    }
    
    .support-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .support-card .card-title {
        font-size: 1.2rem;
        margin-bottom: 15px;
    }
    
    .badge-module {
        background: var(--gradient);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-left: 10px;
    }
    
    .search-box {
        max-width: 400px;
        margin: 20px auto;
    }
    
    .search-box input {
        border-radius: 25px;
        padding: 12px 20px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .search-box input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }
    
    .floating-action {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
    }
    
    .floating-btn {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--gradient);
        color: white;
        border: none;
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    
    .floating-btn:hover {
        transform: scale(1.1) rotate(10deg);
        box-shadow: 0 12px 30px rgba(67, 97, 238, 0.6);
    }
    
    .quick-nav {
        position: sticky;
        top: 20px;
        background: white;
        border-radius: var(--radius);
        padding: 20px;
        box-shadow: var(--shadow);
    }
    
    .quick-nav .nav-link {
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 5px;
        color: var(--dark);
        transition: all 0.3s ease;
    }
    
    .quick-nav .nav-link:hover {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary);
    }
    
    .quick-nav .nav-link.active {
        background: var(--gradient);
        color: white;
    }
    
    @media (max-width: 768px) {
        .module-grid {
            grid-template-columns: 1fr;
        }
        
        .doc-section {
            padding: 25px 20px;
        }
        
        .hero-section {
            padding: 40px 0;
        }
        
        .nav-tabs .nav-link {
            padding: 12px 15px;
            font-size: 0.9rem;
        }
    }
</style>
@endsection

@section('content')
<div class="doc-container">
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">Documentation ATAPOS</h1>
            <p class="lead mb-4">Système complet de point de vente développé par Talou</p>
            <div class="search-box">
                <input type="text" class="form-control" placeholder="🔍 Rechercher dans la documentation...">
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Navigation Rapide -->
        <div class="col-lg-3">
            <div class="quick-nav">
                <h5 class="mb-3">Navigation Rapide</h5>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="#dashboard">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a class="nav-link" href="#inventory">
                        <i class="bi bi-box-seam me-2"></i>Inventaire
                    </a>
                    <a class="nav-link" href="#sales">
                        <i class="bi bi-cash-coin me-2"></i>Ventes
                    </a>
                    <a class="nav-link" href="#purchases">
                        <i class="bi bi-cart-plus me-2"></i>Achats
                    </a>
                    <a class="nav-link" href="#people">
                        <i class="bi bi-people me-2"></i>Personnes
                    </a>
                    <a class="nav-link" href="#reports">
                        <i class="bi bi-graph-up me-2"></i>Rapports
                    </a>
                    <a class="nav-link" href="#system">
                        <i class="bi bi-gear me-2"></i>Système
                    </a>
                </nav>
            </div>
        </div>

        <!-- Contenu Principal -->
        <div class="col-lg-9">
            <!-- Introduction -->
            <div class="doc-section">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2>Bienvenue dans ATAPOS</h2>
                        <p class="lead">Découvrez comment optimiser la gestion de votre entreprise avec notre système de point de vente complet.</p>
                        <p>Cette documentation vous guide à travers tous les modules et fonctionnalités d'ATAPOS. Que vous soyez nouveau ou utilisateur expérimenté, vous trouverez ici toutes les informations nécessaires.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="module-icon mx-auto">
                            <i class="bi bi-book"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation par onglets -->
            <ul class="nav nav-tabs" id="docTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard" type="button" role="tab">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="inventory-tab" data-bs-toggle="tab" data-bs-target="#inventory" type="button" role="tab">
                        <i class="bi bi-box-seam me-2"></i>Inventaire
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales" type="button" role="tab">
                        <i class="bi bi-cash-coin me-2"></i>Ventes
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="purchases-tab" data-bs-toggle="tab" data-bs-target="#purchases" type="button" role="tab">
                        <i class="bi bi-cart-plus me-2"></i>Achats
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="people-tab" data-bs-toggle="tab" data-bs-target="#people" type="button" role="tab">
                        <i class="bi bi-people me-2"></i>Personnes
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab">
                        <i class="bi bi-graph-up me-2"></i>Rapports
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab">
                        <i class="bi bi-gear me-2"></i>Système
                    </button>
                </li>
            </ul>
            
            <div class="tab-content" id="docTabsContent">
                <!-- Section Dashboard -->
                <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
                    <div class="doc-section">
                        <h3><i class="bi bi-speedometer2 me-2"></i>Tableau de Bord</h3>
                        <p>Votre centre de contrôle principal offrant une vue d'ensemble en temps réel des performances de votre entreprise.</p>
                        
                        <div class="module-grid">
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <h5>Analytics en Temps Réel <span class="badge-module">Nouveau</span></h5>
                                <p>Surveillez vos indicateurs de performance clés avec des visualisations interactives.</p>
                                <ul class="feature-list">
                                    <li>Ventes en temps réel</li>
                                    <li>Tendances de croissance</li>
                                    <li>Alertes automatiques</li>
                                    <li>Comparaisons périodiques</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-activity"></i>
                                </div>
                                <h5>Performance Business</h5>
                                <p>Analysez la santé financière de votre entreprise en un coup d'œil.</p>
                                <ul class="feature-list">
                                    <li>Indicateurs de profit</li>
                                    <li>Taux de conversion</li>
                                    <li>Panier moyen</li>
                                    <li>Performance par employé</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="step-by-step">
                            <h5>🚀 Premiers Pas avec le Dashboard</h5>
                            <p><span class="step-number">1</span> Personnalisez votre vue avec les widgets pertinents</p>
                            <p><span class="step-number">2</span> Configurez les alertes pour les seuils importants</p>
                            <p><span class="step-number">3</span> Utilisez les filtres pour analyser des périodes spécifiques</p>
                            <p><span class="step-number">4</span> Exportez vos rapports pour des analyses approfondies</p>
                        </div>
                    </div>
                </div>
                
                <!-- Section Inventaire -->
                <div class="tab-pane fade" id="inventory" role="tabpanel">
                    <div class="doc-section">
                        <h3><i class="bi bi-box-seam me-2"></i>Gestion d'Inventaire</h3>
                        <p>Optimisez votre gestion de stock avec des outils puissants et intuitifs.</p>
                        
                        <div class="module-grid">
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-tags"></i>
                                </div>
                                <h5>Gestion des Catégories</h5>
                                <p>Organisez hiérarchiquement vos produits pour une navigation optimale.</p>
                                <ul class="feature-list">
                                    <li>Structure arborescente illimitée</li>
                                    <li>Attribution en masse</li>
                                    <li>Filtres intelligents</li>
                                    <li>Export des catalogues</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-box"></i>
                                </div>
                                <h5>Gestion des Produits</h5>
                                <p>Gérez efficacement votre catalogue produits avec des outils avancés.</p>
                                <ul class="feature-list">
                                    <li>Fiches produits détaillées</li>
                                    <li>Gestion des variantes</li>
                                    <li>Images haute résolution</li>
                                    <li>Codes-barres et QR codes</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-clipboard-data"></i>
                                </div>
                                <h5>Contrôle des Stocks</h5>
                                <p>Surveillance proactive des niveaux de stock et alertes automatiques.</p>
                                <ul class="feature-list">
                                    <li>Alertes de rupture de stock</li>
                                    <li>Stock minimum intelligent</li>
                                    <li>Inventaire cyclique</li>
                                    <li>Rapports d'obsolescence</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Section Ventes -->
                <div class="tab-pane fade" id="sales" role="tabpanel">
                    <div class="doc-section">
                        <h3><i class="bi bi-cash-coin me-2"></i>Gestion des Ventes</h3>
                        <p>Module complet pour gérer toutes les activités de vente avec efficacité.</p>
                        
                        <div class="module-grid">
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-receipt"></i>
                                </div>
                                <h5>Point de Vente (POS) <span class="badge-module">Populaire</span></h5>
                                <p>Interface de vente intuitive pour un traitement rapide des transactions.</p>
                                <ul class="feature-list">
                                    <li>Interface tactile optimisée</li>
                                    <li>Recherche rapide de produits</li>
                                    <li>Calcul automatique des taxes</li>
                                    <li>Impression de reçus</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-arrow-return-left"></i>
                                </div>
                                <h5>Retours de Vente</h5>
                                <p>Gestion simplifiée des retours clients et remboursements.</p>
                                <ul class="feature-list">
                                    <li>Processus de retour standardisé</li>
                                    <li>Remboursements multiples</li>
                                    <li>Notes de crédit automatiques</li>
                                    <li>Historique des retours</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-percent"></i>
                                </div>
                                <h5>Promotions & Remises</h5>
                                <p>Créez et gérez des campagnes promotionnelles attractives.</p>
                                <ul class="feature-list">
                                    <li>Remises en pourcentage ou fixe</li>
                                    <li>Promotions temporelles</li>
                                    <li>Offres groupées</li>
                                    <li>Codes promo personnalisés</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="step-by-step">
                            <h5>💳 Processus de Vente Standard</h5>
                            <p><span class="step-number">1</span> Sélectionnez les produits via le POS</p>
                            <p><span class="step-number">2</span> Appliquez les remises si nécessaire</p>
                            <p><span class="step-number">3</span> Choisissez le mode de paiement</p>
                            <p><span class="step-number">4</span> Finalisez la transaction</p>
                            <p><span class="step-number">5</span> Imprimez le reçu client</p>
                        </div>
                    </div>
                </div>
                
                <!-- Section Achats -->
                <div class="tab-pane fade" id="purchases" role="tabpanel">
                    <div class="doc-section">
                        <h3><i class="bi bi-cart-plus me-2"></i>Gestion des Achats</h3>
                        <p>Contrôlez vos approvisionnements et relations fournisseurs.</p>
                        
                        <div class="module-grid">
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-bag-check"></i>
                                </div>
                                <h5>Commandes Fournisseurs</h5>
                                <p>Gérez efficacement vos commandes et réapprovisionnements.</p>
                                <ul class="feature-list">
                                    <li>Création de bons de commande</li>
                                    <li>Suivi des livraisons</li>
                                    <li>Réception des marchandises</li>
                                    <li>Contrôle qualité intégré</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-arrow-return-right"></i>
                                </div>
                                <h5>Retours Fournisseurs</h5>
                                <p>Gérez les retours produits vers vos fournisseurs.</p>
                                <ul class="feature-list">
                                    <li>Documentation des retours</li>
                                    <li>Suivi des crédits</li>
                                    <li>RMA automatique</li>
                                    <li>Historique des retours</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-file-text"></i>
                                </div>
                                <h5>Facturation Fournisseurs</h5>
                                <p>Traitez et suivez vos factures d'achat.</p>
                                <ul class="feature-list">
                                    <li>Saisie des factures</li>
                                    <li>Rapprochement automatique</li>
                                    <li>Échéancier de paiement</li>
                                    <li>Historique des transactions</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Section Personnes -->
                <div class="tab-pane fade" id="people" role="tabpanel">
                    <div class="doc-section">
                        <h3><i class="bi bi-people me-2"></i>Gestion des Personnes</h3>
                        <p>Centralisez la gestion de vos clients, fournisseurs et employés.</p>
                        
                        <div class="module-grid">
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-person-check"></i>
                                </div>
                                <h5>Gestion Clients <span class="badge-module">Essentiel</span></h5>
                                <p>Développez et fidélisez votre base client.</p>
                                <ul class="feature-list">
                                    <li>Profils clients détaillés</li>
                                    <li>Historique d'achats</li>
                                    <li>Programme de fidélité</li>
                                    <li>Communication marketing</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <h5>Gestion Fournisseurs</h5>
                                <p>Optimisez vos relations avec les fournisseurs.</p>
                                <ul class="feature-list">
                                    <li>Fiche fournisseur complète</li>
                                    <li>Évaluation des performances</li>
                                    <li>Conditions de paiement</li>
                                    <li>Historique des commandes</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <h5>Gestion Employés</h5>
                                <p>Administrez efficacement votre équipe.</p>
                                <ul class="feature-list">
                                    <li>Fiches employés complètes</li>
                                    <li>Gestion des permissions</li>
                                    <li>Suivi des performances</li>
                                    <li>Planning des congés</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Section Rapports -->
                <div class="tab-pane fade" id="reports" role="tabpanel">
                    <div class="doc-section">
                        <h3><i class="bi bi-graph-up me-2"></i>Rapports & Analytics</h3>
                        <p>Analysez vos performances avec des rapports détaillés et personnalisables.</p>
                        
                        <div class="module-grid">
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-bar-chart"></i>
                                </div>
                                <h5>Rapports de Vente</h5>
                                <p>Analysez vos performances commerciales sous tous les angles.</p>
                                <ul class="feature-list">
                                    <li>Ventes par période</li>
                                    <li>Performance par produit</li>
                                    <li>Analyse par catégorie</li>
                                    <li>Comparaisons annuelles</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-pie-chart"></i>
                                </div>
                                <h5>Rapports Financiers</h5>
                                <p>Suivez la santé financière de votre entreprise.</p>
                                <ul class="feature-list">
                                    <li>Profit et perte</li>
                                    <li>Flux de trésorerie</li>
                                    <li>Balance générale</li>
                                    <li>Analyse des marges</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-clipboard-data"></i>
                                </div>
                                <h5>Rapports Inventaire</h5>
                                <p>Optimisez votre gestion de stock avec des insights précis.</p>
                                <ul class="feature-list">
                                    <li>Niveaux de stock</li>
                                    <li>Rotation des produits</li>
                                    <li>Produits obsolètes</li>
                                    <li>Alertes de réapprovisionnement</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="step-by-step">
                            <h5>📊 Génération de Rapports</h5>
                            <p><span class="step-number">1</span> Sélectionnez le type de rapport souhaité</p>
                            <p><span class="step-number">2</span> Définissez la période d'analyse</p>
                            <p><span class="step-number">3</span> Appliquez les filtres nécessaires</p>
                            <p><span class="step-number">4</span> Visualisez ou exportez le rapport</p>
                        </div>
                    </div>
                </div>
                
                <!-- Section Système -->
                <div class="tab-pane fade" id="system" role="tabpanel">
                    <div class="doc-section">
                        <h3><i class="bi bi-gear me-2"></i>Configuration Système</h3>
                        <p>Personnalisez et optimisez ATAPOS selon vos besoins spécifiques.</p>
                        
                        <div class="module-grid">
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-currency-exchange"></i>
                                </div>
                                <h5>Gestion des Devises</h5>
                                <p>Configurez les paramètres monétaires de votre entreprise.</p>
                                <ul class="feature-list">
                                    <li>Devise principale</li>
                                    <li>Taux de change multiples</li>
                                    <li>Arrondis automatiques</li>
                                    <li>Symboles et formats</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h5>Sécurité & Permissions <span class="badge-module">Important</span></h5>
                                <p>Contrôlez l'accès et sécurisez vos données.</p>
                                <ul class="feature-list">
                                    <li>Gestion des utilisateurs</li>
                                    <li>Niveaux de permission</li>
                                    <li>Journal d'audit</li>
                                    <li>Politiques de mot de passe</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-cloud-arrow-down"></i>
                                </div>
                                <h5>Sauvegarde & Restauration</h5>
                                <p>Protégez vos données contre toute éventualité.</p>
                                <ul class="feature-list">
                                    <li>Sauvegarde automatique</li>
                                    <li>Planification des backups</li>
                                    <li>Restauration rapide</li>
                                    <li>Archivage des données</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-printer"></i>
                                </div>
                                <h5>Configuration Impression</h5>
                                <p>Personnalisez vos impressions et reçus.</p>
                                <ul class="feature-list">
                                    <li>Modèles de reçus</li>
                                    <li>En-têtes personnalisés</li>
                                    <li>Paramètres d'impression</li>
                                    <li>Imprimantes multiples</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-bell"></i>
                                </div>
                                <h5>Notifications & Alertes</h5>
                                <p>Restez informé des événements importants.</p>
                                <ul class="feature-list">
                                    <li>Alertes stock faible</li>
                                    <li>Notifications de vente</li>
                                    <li>Rappels automatiques</li>
                                    <li>Paramètres de notification</li>
                                </ul>
                            </div>
                            
                            <div class="module-card">
                                <div class="module-icon">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <h5>Planification</h5>
                                <p>Organisez vos activités et ressources.</p>
                                <ul class="feature-list">
                                    <li>Planning des employés</li>
                                    <li>Heures d'ouverture</li>
                                    <li>Événements spéciaux</li>
                                    <li>Congés et absences</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="step-by-step">
                            <h5>⚙️ Configuration Initiale</h5>
                            <p><span class="step-number">1</span> Définissez votre devise principale</p>
                            <p><span class="step-number">2</span> Configurez les paramètres de taxe</p>
                            <p><span class="step-number">3</span> Paramétrez les impressions</p>
                            <p><span class="step-number">4</span> Créez vos utilisateurs</p>
                            <p><span class="step-number">5</span> Planifiez vos premières sauvegardes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Support -->
            <div class="doc-section mt-4">
                <h3><i class="bi bi-headset me-2"></i>Support & Assistance</h3>
                <p class="mb-4">Notre équipe est disponible pour vous accompagner dans l'utilisation d'ATAPOS.</p>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="support-card text-center">
                            <i class="bi bi-envelope display-6 mb-3"></i>
                            <h5>Support Email</h5>
                            <p class="mb-0">support@adkpos.com</p>
                            <small>Réponse sous 24h</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="support-card text-center">
                            <i class="bi bi-telephone display-6 mb-3"></i>
                            <h5>Support Téléphonique</h5>
                            <p class="mb-0">+509 XX XX XXXX</p>
                            <small>Lun-Ven 8h-18h</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="support-card text-center">
                            <i class="bi bi-chat-dots display-6 mb-3"></i>
                            <h5>Chat en Direct</h5>
                            <p class="mb-0">Disponible 24/7</p>
                            <small>Assistance immédiate</small>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-muted">© 2024 ATAPOS. Tous droits réservés. Développé par Talou.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bouton Flottant -->
<div class="floating-action">
    <button class="floating-btn" data-bs-toggle="tooltip" data-bs-placement="left" title="Besoin d'aide ?">
        <i class="bi bi-question-lg"></i>
    </button>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Navigation fluide
        document.querySelectorAll('.quick-nav .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetTab = this.getAttribute('href').substring(1);
                const tabTrigger = document.querySelector(`[data-bs-target="#${targetTab}"]`);
                if (tabTrigger) {
                    new bootstrap.Tab(tabTrigger).show();
                }
            });
        });

        // Synchronisation navigation rapide avec onglets
        const tabEls = document.querySelectorAll('button[data-bs-toggle="tab"]');
        tabEls.forEach(tabEl => {
            tabEl.addEventListener('shown.bs.tab', function (e) {
                const target = e.target.getAttribute('data-bs-target').substring(1);
                document.querySelectorAll('.quick-nav .nav-link').forEach(navLink => {
                    navLink.classList.remove('active');
                    if (navLink.getAttribute('href') === `#${target}`) {
                        navLink.classList.add('active');
                    }
                });
            });
        });

        // Recherche en temps réel
        const searchInput = document.querySelector('.search-box input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                if (searchTerm.length > 2) {
                    highlightSearchTerms(searchTerm);
                } else {
                    removeHighlights();
                }
            });
        }

        // Animation des cartes au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Initialiser les animations
        document.querySelectorAll('.module-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    function highlightSearchTerms(term) {
        const elements = document.querySelectorAll('.doc-section, .module-card');
        elements.forEach(el => {
            const text = el.textContent.toLowerCase();
            if (text.includes(term)) {
                el.style.border = '2px solid #4361ee';
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    function removeHighlights() {
        const elements = document.querySelectorAll('.doc-section, .module-card');
        elements.forEach(el => {
            el.style.border = '';
        });
    }
</script>
@endsection