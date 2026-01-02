<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if(!estConnecte()) {
    redirect('connexion.php');
}

// Récupérer les informations de l'utilisateur
try {
    $stmt = $pdo->prepare("SELECT id, nom, prenom, email, date_inscription FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['utilisateur_id']]);
    $utilisateur = $stmt->fetch();
    
    if(!$utilisateur) {
        redirect('deconnexion.php');
    }
    
    // Récupérer les articles de l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE auteur_id = ? ORDER BY date_creation DESC");
    $stmt->execute([$_SESSION['utilisateur_id']]);
    $articles = $stmt->fetchAll();
    
    // Récupérer les commentaires de l'utilisateur
    $stmt = $pdo->prepare("SELECT co.*, a.titre as article_titre 
                           FROM commentaires co 
                           JOIN articles a ON co.article_id = a.id 
                           WHERE co.auteur_id = ? 
                           ORDER BY co.date_commentaire DESC");
    $stmt->execute([$_SESSION['utilisateur_id']]);
    $commentaires = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $erreur = "Erreur lors de la récupération des données";
}

// Traitement du formulaire de modification du profil
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = clean($_POST['nom']);
    $prenom = clean($_POST['prenom']);
    $email = clean($_POST['email']);
    
    if(!empty($nom) && !empty($prenom) && !empty($email)) {
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur_modif = "Email invalide";
        } else {
            try {
                // Vérifier si l'email est déjà utilisé par un autre utilisateur
                $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND id != ?");
                $stmt->execute([$email, $_SESSION['utilisateur_id']]);
                
                if($stmt->fetch()) {
                    $erreur_modif = "Cet email est déjà utilisé";
                } else {
                    // Mettre à jour le profil
                    $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, prenom = ?, email = ? WHERE id = ?");
                    $stmt->execute([$nom, $prenom, $email, $_SESSION['utilisateur_id']]);
                    
                    // Mettre à jour la session
                    $_SESSION['nom'] = $nom;
                    $_SESSION['prenom'] = $prenom;
                    $_SESSION['email'] = $email;
                    
                    $_SESSION['message'] = "Profil mis à jour avec succès";
                    header('Location: profil.php');
                    exit();
                }
            } catch(PDOException $e) {
                $erreur_modif = "Erreur lors de la mise à jour du profil";
            }
        }
    } else {
        $erreur_modif = "Veuillez remplir tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - <?= SITE_NAME ?></title>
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
        .profile-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; }
        
        .profile-card, .profile-form, .activity-section { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .profile-info h2 { color: #2c3e50; margin-bottom: 1.5rem; }
        .info-item { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #eee; }
        .info-item:last-child { border-bottom: none; }
        .info-label { font-weight: bold; color: #555; }
        .info-value { color: #333; }
        
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; color: #555; font-weight: bold; }
        input[type="text"], input[type="email"] { width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 5px; font-size: 1rem; transition: border-color 0.3s; }
        input:focus { outline: none; border-color: #3498db; }
        .btn { padding: 0.75rem 1.5rem; background: #3498db; color: white; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer; transition: background 0.3s; }
        .btn:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
        
        .activity-tabs { display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 2px solid #eee; }
        .tab-btn { padding: 1rem 1.5rem; background: none; border: none; color: #7f8c8d; cursor: pointer; font-size: 1rem; transition: color 0.3s; border-bottom: 3px solid transparent; }
        .tab-btn.active { color: #3498db; border-bottom-color: #3498db; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .activity-item { padding: 1rem 0; border-bottom: 1px solid #eee; }
        .activity-item:last-child { border-bottom: none; }
        .activity-title { color: #2c3e50; text-decoration: none; font-weight: bold; display: block; margin-bottom: 0.5rem; }
        .activity-title:hover { color: #3498db; }
        .activity-meta { color: #7f8c8d; font-size: 0.9rem; }
        
        .no-activity { text-align: center; padding: 2rem; color: #7f8c8d; }
        
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        @media (max-width: 768px) {
            .profile-grid { grid-template-columns: 1fr; }
        }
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
                        <li><a href="profil.php">Mon Profil</a></li>
                        <?php if(estAdmin()): ?>
                            <li><a href="admin/">Admin</a></li>
                        <?php endif; ?>
                        <li><a href="deconnexion.php">Déconnexion</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h1>Mon Profil</h1>
            <p>Gérez vos informations personnelles et votre activité</p>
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

            <div class="profile-grid">
                <div>
                    <div class="profile-card">
                        <div class="profile-info">
                            <h2>Informations personnelles</h2>
                            <div class="info-item">
                                <span class="info-label">Nom</span>
                                <span class="info-value"><?= clean($utilisateur['nom']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Prénom</span>
                                <span class="info-value"><?= clean($utilisateur['prenom']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email</span>
                                <span class="info-value"><?= clean($utilisateur['email']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Date d'inscription</span>
                                <span class="info-value"><?= date('d/m/Y', strtotime($utilisateur['date_inscription'])) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Rôle</span>
                                <span class="info-value"><?= ucfirst($_SESSION['role']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="profile-form">
                        <h2>Modifier mes informations</h2>
                        <?php if(isset($erreur_modif)): ?>
                            <div class="alert alert-error">
                                <?= $erreur_modif ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="form-group">
                                <label for="nom">Nom</label>
                                <input type="text" id="nom" name="nom" required value="<?= clean($utilisateur['nom']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="prenom">Prénom</label>
                                <input type="text" id="prenom" name="prenom" required value="<?= clean($utilisateur['prenom']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required value="<?= clean($utilisateur['email']) ?>">
                            </div>
                            
                            <button type="submit" class="btn">Mettre à jour</button>
                        </form>
                    </div>

                    <div class="activity-section">
                        <h2>Mon activité</h2>
                        <div class="activity-tabs">
                            <button class="tab-btn active" onclick="showTab('articles')">Mes articles (<?= count($articles) ?>)</button>
                            <button class="tab-btn" onclick="showTab('commentaires')">Mes commentaires (<?= count($commentaires) ?>)</button>
                        </div>
                        
                        <div id="articles" class="tab-content active">
                            <?php if(!empty($articles)): ?>
                                <?php foreach($articles as $article): ?>
                                    <div class="activity-item">
                                        <a href="article.php?id=<?= $article['id'] ?>" class="activity-title">
                                            <?= clean($article['titre']) ?>
                                        </a>
                                        <div class="activity-meta">
                                            Publié le <?= date('d/m/Y à H:i', strtotime($article['date_creation'])) ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="no-activity">
                                    <p>Vous n'avez publié aucun article pour le moment.</p>
                                    <?php if(estAdmin()): ?>
                                        <a href="admin/creer_article.php" class="btn" style="margin-top: 1rem;">Créer un article</a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div id="commentaires" class="tab-content">
                            <?php if(!empty($commentaires)): ?>
                                <?php foreach($commentaires as $commentaire): ?>
                                    <div class="activity-item">
                                        <a href="article.php?id=<?= $commentaire['article_id'] ?>" class="activity-title">
                                            Commentaire sur "<?= clean($commentaire['article_titre']) ?>"
                                        </a>
                                        <div class="activity-meta">
                                            Le <?= date('d/m/Y à H:i', strtotime($commentaire['date_commentaire'])) ?>
                                        </div>
                                        <div style="margin-top: 0.5rem; color: #555;">
                                            <?= substr(strip_tags($commentaire['contenu']), 0, 100) ?>...
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="no-activity">
                                    <p>Vous n'avez laissé aucun commentaire pour le moment.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function showTab(tabName) {
            // Masquer tous les contenus
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Désactiver tous les boutons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Afficher le contenu sélectionné
            document.getElementById(tabName).classList.add('active');
            
            // Activer le bouton cliqué
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
