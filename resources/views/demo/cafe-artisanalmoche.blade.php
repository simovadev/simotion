<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grain Noir - Coffee House Paris</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Juste quelques styles basiques en plus de Bootstrap */
        body {
            font-family: Arial, sans-serif;
        }
        
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200') center/cover;
            color: white;
            padding: 150px 0;
            text-align: center;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-weight: bold;
        }
        
        .product-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        footer {
            background-color: #333;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Navbar Bootstrap standard -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#"><strong>Grain Noir</strong></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#produits">Nos Cafés</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div id="accueil" class="hero-section">
        <div class="container">
            <h1 class="display-3">Bienvenue chez Grain Noir</h1>
            <p class="lead">Votre Coffee House à Paris depuis 2018</p>
            <a href="#produits" class="btn btn-primary btn-lg mt-3">Découvrir nos cafés</a>
        </div>
    </div>

    <!-- Section Info avec cards Bootstrap -->
    <div class="container my-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-coffee fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Torréfaction Artisanale</h5>
                        <p class="card-text">Nous torréfions nos grains sur place pour garantir la fraîcheur.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-globe fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Sélection Mondiale</h5>
                        <p class="card-text">Des cafés d'exception en provenance du monde entier.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-leaf fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Commerce Équitable</h5>
                        <p class="card-text">Nous travaillons directement avec les producteurs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Produits -->
    <div id="produits" class="container my-5">
        <h2 class="section-title">Nos Origines</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=400" class="card-img-top product-img" alt="Ethiopie">
                    <div class="card-body">
                        <span class="badge bg-secondary">Ethiopie</span>
                        <h5 class="card-title mt-2">Yirgacheffe</h5>
                        <p class="card-text">Notes florales et fruitées, acidité vive.</p>
                        <p class="text-primary"><strong>14,90€ / 250g</strong></p>
                        <button class="btn btn-primary">Ajouter au panier</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=400" class="card-img-top product-img" alt="Colombie">
                    <div class="card-body">
                        <span class="badge bg-secondary">Colombie</span>
                        <h5 class="card-title mt-2">Huila Supremo</h5>
                        <p class="card-text">Douceur caramélisée, équilibré.</p>
                        <p class="text-primary"><strong>12,50€ / 250g</strong></p>
                        <button class="btn btn-primary">Ajouter au panier</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400" class="card-img-top product-img" alt="Guatemala">
                    <div class="card-body">
                        <span class="badge bg-secondary">Guatemala</span>
                        <h5 class="card-title mt-2">Antigua</h5>
                        <p class="card-text">Corps riche, notes chocolatées.</p>
                        <p class="text-primary"><strong>15,90€ / 250g</strong></p>
                        <button class="btn btn-primary">Ajouter au panier</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1498804103079-a6351b050096?w=400" class="card-img-top product-img" alt="Bresil">
                    <div class="card-body">
                        <span class="badge bg-secondary">Brésil</span>
                        <h5 class="card-title mt-2">Santos</h5>
                        <p class="card-text">Doux et rond, notes de noisette.</p>
                        <p class="text-primary"><strong>11,90€ / 250g</strong></p>
                        <button class="btn btn-primary">Ajouter au panier</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=400" class="card-img-top product-img" alt="Kenya">
                    <div class="card-body">
                        <span class="badge bg-secondary">Kenya</span>
                        <h5 class="card-title mt-2">AA Nyeri</h5>
                        <p class="card-text">Acidité vive, arômes complexes.</p>
                        <p class="text-primary"><strong>16,90€ / 250g</strong></p>
                        <button class="btn btn-primary">Ajouter au panier</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400" class="card-img-top product-img" alt="Costa Rica">
                    <div class="card-body">
                        <span class="badge bg-secondary">Costa Rica</span>
                        <h5 class="card-title mt-2">Tarrazu</h5>
                        <p class="card-text">Équilibré, notes d'agrumes.</p>
                        <p class="text-primary"><strong>13,50€ / 250g</strong></p>
                        <button class="btn btn-primary">Ajouter au panier</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Process avec Timeline -->
    <div class="bg-light py-5">
        <div class="container">
            <h2 class="section-title">Notre Processus</h2>
            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <div class="bg-white p-4 rounded shadow-sm">
                        <div class="badge bg-primary rounded-circle p-3 mb-3">1</div>
                        <h5>Sélection</h5>
                        <p>Choix des meilleurs lots</p>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="bg-white p-4 rounded shadow-sm">
                        <div class="badge bg-primary rounded-circle p-3 mb-3">2</div>
                        <h5>Torréfaction</h5>
                        <p>Profil unique pour chaque origine</p>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="bg-white p-4 rounded shadow-sm">
                        <div class="badge bg-primary rounded-circle p-3 mb-3">3</div>
                        <h5>Dégazage</h5>
                        <p>48h de repos nécessaire</p>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="bg-white p-4 rounded shadow-sm">
                        <div class="badge bg-primary rounded-circle p-3 mb-3">4</div>
                        <h5>Conditionnement</h5>
                        <p>Emballage hermétique</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Menu -->
    <div id="menu" class="container my-5">
        <h2 class="section-title">Notre Menu</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Espresso</h5>
                            <small>Simple ou double</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">2,50€</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Americano</h5>
                            <small>Espresso allongé</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">3,00€</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Flat White</h5>
                            <small>Double ristretto, lait micro-mousse</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">4,50€</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Cappuccino</h5>
                            <small>Espresso, lait mousseux</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">4,00€</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">V60 Filter</h5>
                            <small>Extraction douce, origine du jour</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">5,00€</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Cold Brew</h5>
                            <small>Infusion froide 24h</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">5,50€</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Contact -->
    <div id="contact" class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2>Contactez-nous</h2>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-control" placeholder="Votre nom">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="votre@email.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Votre message..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <h2>Nos Informations</h2>
                    <div class="card mt-4">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-map-marker-alt"></i> Adresse</h5>
                            <p class="card-text">42 Rue du Café<br>75011 Paris</p>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-clock"></i> Horaires</h5>
                            <p class="card-text">Mardi - Samedi : 8h – 19h<br>Dimanche : 9h – 14h</p>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-phone"></i> Téléphone</h5>
                            <p class="card-text">01 42 XX XX XX</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Grain Noir</h5>
                    <p>Coffee House d'exception à Paris depuis 2018.</p>
                </div>
                <div class="col-md-4">
                    <h5>Navigation</h5>
                    <ul class="list-unstyled">
                        <li><a href="#accueil" class="text-white text-decoration-none">Accueil</a></li>
                        <li><a href="#produits" class="text-white text-decoration-none">Nos Cafés</a></li>
                        <li><a href="#menu" class="text-white text-decoration-none">Menu</a></li>
                        <li><a href="#contact" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Suivez-nous</h5>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-2x"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter fa-2x"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 Grain Noir. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>