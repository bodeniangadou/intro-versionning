<?php
include('db.php');

if (!empty($_POST['nom']) && !empty($_POST['password'])) {
    $nom = $_POST['nom'];
    // On hache le mot de passe pour la sécurité
    $pass_hache = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $req = $pdo->prepare('INSERT INTO user(nom, password) VALUES(?, ?)');
    $req->execute([$nom, $pass_hache]);

    echo "Inscription réussie ! <a href='identification.php'>Connectez-vous ici</a>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
</head>
<body>
    <h2>Créer un compte</h2>
    <form method="POST">
        <input type="text" name="nom" placeholder="Votre nom" required><br>
        <input type="password" name="password" placeholder="Mot de passe" required><br>
        <button type="submit">S'inscrire</button>
    </form>
    <a href="index.php">Retour à l'accueil</a>
</body>
</html>