<?php
require_once 'config.php';

// Vérifier si un ID d'article est fourni
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('articles.php');
}

$article_id = (int)$_GET['id'];

// Récupérer l'article
try {
    $stmt = $pdo->prepare("SELECT a.*, u.nom as auteur_nom, u.prenom as auteur_prenom, c.nom as categorie_nom
                           FROM articles a 
                           JOIN utilisateurs u ON a.auteur_id = u.id 
                           LEFT JOIN categories c ON a.categorie_id = c.id 
                           WHERE a.id = ?");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch();
    
    if(!$article) {
        redirect('articles.php');
    }
    
    // Récupérer les commentaires
    $stmt = $pdo->prepare("SELECT co.*, u.nom as auteur_nom, u.prenom as auteur_prenom
                           FROM commentaires co 
                           JOIN utilisateurs u ON co.auteur_id = u.id 
                           WHERE co.article_id = ? 
                           ORDER BY co.date_commentaire DESC");
    $stmt->execute([$article_id]);
    $commentaires = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $erreur = "Erreur lors de la récupération de l'article";
}

// Traitement du formulaire de commentaire
if($_SERVER['REQUEST_METHOD'] === 'POST' && estConnecte()) {
    $contenu = clean($_POST['contenu']);
    
    if(!empty($contenu)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO commentaires (contenu, auteur_id, article_id) VALUES (?, ?, ?)");
            $stmt->execute([$contenu, $_SESSION['utilisateur_id'], $article_id]);
            
            $_SESSION['message'] = "Commentaire ajouté avec succès";
            header("Location: article.php?id=$article_id");
            exit();
        } catch(PDOException $e) {
            $erreur_commentaire = "Erreur lors de l'ajout du commentaire";
        }
    } else {
        $erreur_commentaire = "Veuillez remplir le contenu du commentaire";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($article['titre']) ?> - <?= SITE_NAME ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f8f9fa; }
        .container { max-width: 900px; margin: 0 auto; padding: 0 20px; }
        
        header { background: #2c3e50; color: white; padding: 1rem 0; }
        .header-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 2rem; }
        nav a { color: white; text-decoration: none; transition: color 0.3s; }
        nav a:hover { color: #3498db; }
        
        .article-header { background: white; padding: 2rem 0; border-bottom: 1px solid #eee; }
        .article-title { font-size: 2.5rem; color: #2c3e50; margin-bottom: 1rem; line-height: 1.2; }
        .article-meta { color: #7f8c8d; font-size: 1rem; display: flex; gap: 2rem; align-items: center; }
        .category-tag { background: #3498db; color: white; padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.8rem; text-decoration: none; }
        .category-tag:hover { background: #2980b9; }
        
        .content { padding: 3rem 0; }
        .article-content { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 3rem; }
        .article-content p { margin-bottom: 1rem; }
        .article-content h2 { color: #2c3e50; margin: 2rem 0 1rem 0; }
        
        .comments-section { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .comments-title { font-size: 1.5rem; color: #2c3e50; margin-bottom: 2rem; }
        .comment-form { margin-bottom: 3rem; padding: 1.5rem; background: #f8f9fa; border-radius: 8px; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #555; font-weight: bold; }
        textarea { width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 5px; font-size: 1rem; min-height: 100px; resize: vertical; }
        textarea:focus { outline: none; border-color: #3498db; }
        .btn { padding: 0.75rem 1.5rem; background: #3498db; color: white; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer; transition: background 0.3s; }
        .btn:hover { background: #2980b9; }
        
        .comment { border-bottom: 1px solid #eee; padding: 1.5rem 0; }
        .comment:last-child { border-bottom: none; }
        .comment-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; }
        .comment-author { font-weight: bold; color: #2c3e50; }
        .comment-date { color: #7f8c8d; font-size: 0.9rem; }
        .comment-content { color: #555; line-height: 1.6; }
        
        .no-comments { text-align: center; padding: 2rem; color: #7f8c8d; }
        
        .back-link { margin-bottom: 2rem; }
        .back-link a { color: #3498db; text-decoration: none; font-weight: bold; }
        .back-link a:hover { text-decoration: underline; }
        
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .login-prompt { text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px; margin-bottom: 2rem; }
        .login-prompt a { color: #3498db; text-decoration: none; font-weight: bold; }
        .login-prompt a:hover { text-decoration: underline; }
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

    <main class="content">
        <div class="container">
            <div class="back-link">
                <a href="articles.php">← Retour aux articles</a>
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

            <article>
                <div class="article-header">
                    <h1 class="article-title"><?= clean($article['titre']) ?></h1>
                    <div class="article-meta">
                        <span>Par <?= clean($article['auteur_prenom']) ?> <?= clean($article['auteur_nom']) ?></span>
                        <span><?= date('d/m/Y à H:i', strtotime($article['date_creation'])) ?></span>
                        <?php if($article['categorie_nom']): ?>
                            <a href="categorie.php?id=<?= $article['categorie_id'] ?>" class="category-tag">
                                <?= clean($article['categorie_nom']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="article-content">
                    <?= nl2br(clean($article['contenu'])) ?>
                </div>
            </article>

            <section class="comments-section">
                <h2 class="comments-title">Commentaires (<?= count($commentaires) ?>)</h2>
                
                <?php if(estConnecte()): ?>
                    <div class="comment-form">
                        <h3>Ajouter un commentaire</h3>
                        <?php if(isset($erreur_commentaire)): ?>
                            <div class="alert alert-error">
                                <?= $erreur_commentaire ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="form-group">
                                <label for="contenu">Votre commentaire</label>
                                <textarea id="contenu" name="contenu" required placeholder="Écrivez votre commentaire ici..."></textarea>
                            </div>
                            <button type="submit" class="btn">Publier le commentaire</button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="login-prompt">
                        <p>Vous devez être connecté pour laisser un commentaire.</p>
                        <p><a href="connexion.php">Se connecter</a> ou <a href="inscription.php">S'inscrire</a></p>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($commentaires)): ?>
                    <?php foreach($commentaires as $commentaire): ?>
                        <div class="comment">
                            <div class="comment-header">
                                <span class="comment-author"><?= clean($commentaire['auteur_prenom']) ?> <?= clean($commentaire['auteur_nom']) ?></span>
                                <span class="comment-date"><?= date('d/m/Y à H:i', strtotime($commentaire['date_commentaire'])) ?></span>
                            </div>
                            <div class="comment-content">
                                <?= nl2br(clean($commentaire['contenu'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-comments">
                        <p>Soyez le premier à commenter cet article !</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
</body>
</html>
