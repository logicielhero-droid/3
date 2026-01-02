<?php
require_once 'config.php';

// Traitement du formulaire d'inscription
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = clean($_POST['nom']);
    $prenom = clean($_POST['prenom']);
    $email = clean($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $mot_de_passe_confirm = $_POST['mot_de_passe_confirm'];
    
    // Validation
    if(!empty($nom) && !empty($prenom) && !empty($email) && !empty($mot_de_passe)) {
        if($mot_de_passe !== $mot_de_passe_confirm) {
            $erreur = "Les mots de passe ne correspondent pas";
        } elseif(strlen($mot_de_passe) < 6) {
            $erreur = "Le mot de passe doit contenir au moins 6 caractères";
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "Email invalide";
        } else {
            try {
                // Vérifier si l'email existe déjà
                $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
                $stmt->execute([$email]);
                
                if($stmt->fetch()) {
                    $erreur = "Cet email est déjà utilisé";
                } else {
                    // Insérer le nouvel utilisateur
                    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$nom, $prenom, $email, $mot_de_passe_hash]);
                    
                    $_SESSION['message'] = "Inscription réussie ! Vous pouvez maintenant vous connecter";
                    redirect('connexion.php');
                }
            } catch(PDOException $e) {
                $erreur = "Erreur lors de l'inscription";
            }
        }
    } else {
        $erreur = "Veuillez remplir tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - <?= SITE_NAME ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .register-container { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); width: 100%; max-width: 450px; }
        .logo { text-align: center; margin-bottom: 2rem; color: #2c3e50; font-size: 1.8rem; font-weight: bold; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; color: #555; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 5px; font-size: 1rem; transition: border-color 0.3s; }
        input:focus { outline: none; border-color: #3498db; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .btn { width: 100%; padding: 0.75rem; background: #27ae60; color: white; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer; transition: background 0.3s; }
        .btn:hover { background: #229954; }
        .links { text-align: center; margin-top: 1.5rem; }
        .links a { color: #3498db; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .back-link { text-align: center; margin-top: 1rem; }
        .back-link a { color: #7f8c8d; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo"><?= SITE_NAME ?></div>
        <h2 style="text-align: center; margin-bottom: 1.5rem; color: #2c3e50;">Créer un compte</h2>
        
        <?php if(isset($erreur)): ?>
            <div class="alert alert-error">
                <?= $erreur ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" required value="<?= isset($_POST['nom']) ? clean($_POST['nom']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" required value="<?= isset($_POST['prenom']) ? clean($_POST['prenom']) : '' ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? clean($_POST['email']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="6">
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe_confirm">Confirmer le mot de passe</label>
                <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm" required minlength="6">
            </div>
            
            <button type="submit" class="btn">S'inscrire</button>
        </form>
        
        <div class="links">
            <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
        </div>
        
        <div class="back-link">
            <a href="index.php">← Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>
