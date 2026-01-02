<?php
// Test de connexion à la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'site_web');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    echo "<h2>✅ Connexion réussie à la base de données !</h2>";
    
    // Vérifier si les tables existent
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Tables trouvées :</h3>";
    echo "<ul>";
    foreach($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
    // Vérifier si l'utilisateur admin existe
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute(['admin@site.com']);
    $admin = $stmt->fetch();
    
    if($admin) {
        echo "<h3>✅ Utilisateur admin trouvé :</h3>";
        echo "<p>Email : " . $admin['email'] . "</p>";
        echo "<p>Nom : " . $admin['nom'] . " " . $admin['prenom'] . "</p>";
    } else {
        echo "<h3>❌ Aucun utilisateur admin trouvé</h3>";
    }
    
} catch(PDOException $e) {
    echo "<h2>❌ Erreur de connexion :</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
