<?php
require_once 'config.php';

// Traitement du formulaire de connexion
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    if(!empty($email) && !empty($mot_de_passe)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
            $stmt->execute([$email]);
            $utilisateur = $stmt->fetch();
            
            if($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
                $_SESSION['utilisateur_id'] = $utilisateur['id'];
                $_SESSION['email'] = $utilisateur['email'];
                $_SESSION['nom'] = $utilisateur['nom'];
                $_SESSION['prenom'] = $utilisateur['prenom'];
                $_SESSION['role'] = $utilisateur['role'];
                
                $_SESSION['message'] = "Connexion réussie ! Bienvenue " . $utilisateur['prenom'];
                redirect('index.php');
            } else {
                $erreur = "Email ou mot de passe incorrect";
            }
        } catch(PDOException $e) {
            $erreur = "Erreur lors de la connexion";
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
    <title>Connexion - <?= SITE_NAME ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-container { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
        .logo { text-align: center; margin-bottom: 2rem; color: #2c3e50; font-size: 1.8rem; font-weight: bold; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; color: #555; font-weight: bold; }
        input[type="email"], input[type="password"] { width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 5px; font-size: 1rem; transition: border-color 0.3s; }
        input:focus { outline: none; border-color: #3498db; }
        .btn { width: 100%; padding: 0.75rem; background: #3498db; color: white; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer; transition: background 0.3s; }
        .btn:hover { background: #2980b9; }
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
    <div class="login-container">
        <div class="logo"><?= SITE_NAME ?></div>
        <h2 style="text-align: center; margin-bottom: 1.5rem; color: #2c3e50;">Connexion</h2>
        
        <?php if(isset($erreur)): ?>
            <div class="alert alert-error">
                <?= $erreur ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? clean($_POST['email']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            
            <button type="submit" class="btn">Se connecter</button>
        </form>
        
        <div class="links">
            <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
        </div>
        
        <div class="back-link">
            <a href="index.php">← Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>
