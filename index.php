<?php
require_once 'config.php';

// Récupérer les articles récents
try {
    $stmt = $pdo->query("SELECT a.*, u.nom as auteur_nom, u.prenom as auteur_prenom 
                         FROM articles a 
                         JOIN utilisateurs u ON a.auteur_id = u.id 
                         ORDER BY a.date_creation DESC 
                         LIMIT 5");
    $articles = $stmt->fetchAll();
    
    // Récupérer les catégories
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    $categories = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $erreur = "Erreur lors de la récupération des données";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Accueil</title>
    <!-- Liens vers le CSS et les icônes -->
    <link rel="stylesheet" href="static/Style.css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation (Structure adaptée au CSS) -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <h2><?= SITE_NAME ?></h2>
            </a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Accueil</a></li>
                <li><a href="articles.php" class="nav-link">Articles</a></li>
                <li><a href="categories.php" class="nav-link">Catégories</a></li>
                <?php if(estConnecte()): ?>
                    <li><a href="profil.php" class="nav-link">Mon Profil</a></li>
                    <?php if(estAdmin()): ?>
                        <li><a href="admin/" class="nav-link">Admin</a></li>
                    <?php endif; ?>
                    <li><a href="deconnexion.php" class="nav-link">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="connexion.php" class="nav-link">Connexion</a></li>
                    <li><a href="inscription.php" class="nav-link">Inscription</a></li>
                <?php endif; ?>
            </ul>
            <div class="nav-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Section Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Bienvenue sur <?= SITE_NAME ?></h1>
            <p>Découvrez nos derniers articles et actualités</p>
        </div>
    </section>

    <!-- Contenu Principal -->
    <main class="section">
        <div class="container">
            <?php if(isset($_SESSION['message'])): ?>
                <div class="alert alert-success" style="margin-top: 100px;">
                    <?= $_SESSION['message'] ?>
                    <?php unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($erreur)): ?>
                <div class="alert alert-error">
                    <?= $erreur ?>
                </div>
            <?php endif; ?>

            <h2 style="margin-bottom: 2rem;">Derniers Articles</h2>
            <?php if(!empty($articles)): ?>
                <!-- Utilisation de la grille CSS du thème -->
                <div class="articles-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <?php foreach($articles as $article): ?>
                        <!-- Adaptation des cartes articles au style 'artiste-card' du CSS -->
                        <article class="artiste-card">
                            <div class="artiste-image">
                                <div class="image-placeholder"><i class="fas fa-newspaper"></i></div>
                            </div>
                            <div class="artiste-info">
                                <h3><?= clean($article['titre']) ?></h3>
                                <p style="font-size: 0.9rem; color: #888;">
                                    Par <?= clean($article['auteur_prenom']) ?> le <?= date('d/m/Y', strtotime($article['date_creation'])) ?>
                                </p>
                                <p><?= substr(strip_tags($article['contenu']), 0, 100) ?>...</p>
                                <div class="artiste-actions">
                                    <a href="article.php?id=<?= $article['id'] ?>" class="btn btn-primary btn-sm">Lire la suite</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Aucun article publié pour le moment.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Lien vers le JavaScript -->
    <script src="static/script.js/script.js"></script>
</body>
</html>
