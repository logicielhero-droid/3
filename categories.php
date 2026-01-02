<?php
require_once 'config.php';

// Récupérer toutes les catégories
try {
    $stmt = $pdo->query("SELECT c.*, COUNT(a.id) as nombre_articles
                         FROM categories c 
                         LEFT JOIN articles a ON c.id = a.categorie_id 
                         GROUP BY c.id 
                         ORDER BY c.nom");
    $categories = $stmt->fetchAll();
} catch(PDOException $e) {
    $erreur = "Erreur lors de la récupération des catégories";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - <?= SITE_NAME ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f8f9fa; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        header { background: #2c3e50; color: white; padding: 1rem 0; }
        .header-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 2rem; }
        nav a { color: white; text-decoration: none; transition: color 0.3s; }
        nav a:hover { color: #3498db; }
        
        .page-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 3rem 0; text-align: center; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 0.5rem; }
        
        .content { padding: 3rem 0; }
        .categories-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }
        .category-card { background: white; border-radius: 10px; padding: 2rem; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; text-decoration: none; color: inherit; }
        .category-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .category-icon { font-size: 3rem; margin-bottom: 1rem; }
        .category-name { font-size: 1.5rem; font-weight: bold; color: #2c3e50; margin-bottom: 0.5rem; }
        .category-description { color: #7f8c8d; margin-bottom: 1rem; line-height: 1.5; }
        .category-count { background: #3498db; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; display: inline-block; }
        
        .no-categories { text-align: center; padding: 3rem; background: white; border-radius: 10px; }
        .no-categories h2 { color: #7f8c8d; margin-bottom: 1rem; }
        
        footer { background: #2c3e50; color: white; text-align: center; padding: 2rem 0; margin-top: 3rem; }
        
        .alert { padding: 1rem; margin: 1rem 0; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo"><?= SITE_NAME ?></div>
                <nav>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="articles.php">Articles</a></li>
                        <li><a href="categories.php">Catégories</a></li>
                        <?php if(estConnecte()): ?>
                            <li><a href="profil.php">Mon Profil</a></li>
                            <?php if(estAdmin()): ?>
                                <li><a href="admin/">Admin</a></li>
                            <?php endif; ?>
                            <li><a href="deconnexion.php">Déconnexion</a></li>
                        <?php else: ?>
                            <li><a href="connexion.php">Connexion</a></li>
                            <li><a href="inscription.php">Inscription</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h1>Catégories</h1>
            <p>Explorez nos articles par catégorie</p>
        </div>
    </section>

    <main class="content">
        <div class="container">
            <?php if(isset($_SESSION['message'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['message'] ?>
                    <?php unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($erreur)): ?>
                <div class="alert alert-error">
                    <?= $erreur ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($categories)): ?>
                <div class="categories-grid">
                    <?php foreach($categories as $categorie): ?>
                        <a href="categorie.php?id=<?= $categorie['id'] ?>" class="category-card">
                            <div class="category-icon">📁</div>
                            <div class="category-name"><?= clean($categorie['nom']) ?></div>
                            <div class="category-description"><?= clean($categorie['description']) ?></div>
                            <div class="category-count">
                                <?= $categorie['nombre_articles'] ?> article<?= $categorie['nombre_articles'] > 1 ? 's' : '' ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-categories">
                    <h2>Aucune catégorie trouvée</h2>
                    <p>Les catégories apparaîtront ici une fois créées.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
