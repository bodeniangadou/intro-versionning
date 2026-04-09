<?php
session_start(); // Très important pour gérer la connexion sur toutes les pages
include('db.php');

if (!empty($_POST['nom']) && !empty($_POST['password'])) {
    $nom = $_POST['nom'];
    
    // 1. On cherche l'utilisateur par son nom
    $req = $pdo->prepare('SELECT * FROM user WHERE nom = ?');
    $req->execute([$nom]);
    $user = $req->fetch();

    // 2. On vérifie si l'utilisateur existe et si le mot de passe est bon
    if ($user && password_verify($_POST['password'], $user['password'])) {
        // Le mot de passe est correct !
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        
        header('Location: ecrire.php'); // On l'envoie vers la page de rédaction
        exit();
    } else {
        $erreur = "Nom ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Identification</title>
</head>
<body>
    <h2>Connexion au blog</h2>
    <?php if(isset($erreur)) echo "<p style='color:red'>$erreur</p>"; ?>
    
    <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required><br>
        <input type="password" name="password" placeholder="Mot de passe" required><br>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>