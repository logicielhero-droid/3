<?php
require_once 'config.php';

// Vérifier si un ID de catégorie est fourni
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('categories.php');
}

$categorie_id = (int)$_GET['id'];

// Récupérer la catégorie
try {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$categorie_id]);
    $categorie = $stmt->fetch();
    
    if(!$categorie) {
        redirect('categories.php');
    }
    
    // Récupérer les articles de cette catégorie
    $stmt = $pdo->prepare("SELECT a.*, u.nom as auteur_nom, u.prenom as auteur_prenom
                           FROM articles a 
                           JOIN utilisateurs u ON a.auteur_id = u.id 
                           WHERE a.categorie_id = ? 
                           ORDER BY a.date_creation DESC");
    $stmt->execute([$categorie_id]);
    $articles = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $erreur = "Erreur lors de la récupération des données";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($categorie['nom']) ?> - <?= SITE_NAME ?></title>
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
        
        .category-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 3rem 0; text-align: center; }
        .category-title { font-size: 2.5rem; margin-bottom: 1rem; }
        .category-description { font-size: 1.1rem; opacity: 0.9; max-width: 600px; margin: 0 auto; }
        
        .content { padding: 3rem 0; }
        .articles-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; }
        .article-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .article-card:hover { transform: translateY(-5px); }
        .article-content { padding: 1.5rem; }
        .article-title { color: #2c3e50; margin-bottom: 0.5rem; text-decoration: none; display: block; font-size: 1.3rem; font-weight: bold; }
        .article-title:hover { color: #3498db; }
        .article-meta { color: #7f8c8d; font-size: 0.9rem; margin-bottom: 1rem; }
        .article-excerpt { color: #555; line-height: 1.6; margin-bottom: 1rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #3498db; color: white; text-decoration: none; border-radius: 5px; transition: background 0.3s; }
        .btn:hover { background: #2980b9; }
        
        .no-articles { text-align: center; padding: 3rem; background: white; border-radius: 10px; }
        .no-articles h2 { color: #7f8c8d; margin-bottom: 1rem; }
        
        .back-link { margin-bottom: 2rem; }
        .back-link a { color: #3498db; text-decoration: none; font-weight: bold; }
        .back-link a:hover { text-decoration: underline; }
        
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

    <section class="category-header">
        <div class="container">
            <h1 class="category-title"><?= clean($categorie['nom']) ?></h1>
            <p class="category-description"><?= clean($categorie['description']) ?></p>
        </div>
    </section>

    <main class="content">
        <div class="container">
            <div class="back-link">
                <a href="categories.php">← Retour aux catégories</a>
            </div>
            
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

            <h2 style="margin-bottom: 2rem;">Articles dans cette catégorie (<?= count($articles) ?>)</h2>

            <?php if(!empty($articles)): ?>
                <div class="articles-grid">
                    <?php foreach($articles as $article): ?>
                        <article class="article-card">
                            <div class="article-content">
                                <a href="article.php?id=<?= $article['id'] ?>" class="article-title">
                                    <?= clean($article['titre']) ?>
                                </a>
                                <div class="article-meta">
                                    Par <?= clean($article['auteur_prenom']) ?> <?= clean($article['auteur_nom']) ?>
                                    le <?= date('d/m/Y', strtotime($article['date_creation'])) ?>
                                </div>
                                <div class="article-excerpt">
                                    <?= substr(strip_tags($article['contenu']), 0, 200) ?>...
                                </div>
                                <a href="article.php?id=<?= $article['id'] ?>" class="btn">Lire la suite</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-articles">
                    <h2>Aucun article dans cette catégorie</h2>
                    <p>Soyez le premier à publier un article dans cette catégorie !</p>
                    <?php if(estConnecte()): ?>
                        <a href="admin/creer_article.php" class="btn" style="margin-top: 1rem;">Créer un article</a>
                    <?php endif; ?>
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
