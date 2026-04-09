<?php
include('db.php');

// On récupère tous les utilisateurs
$reponse = $pdo->query('SELECT * FROM user');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Accueil des Blogs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Bienvenue sur la plateforme de Blogs</h1>

    <h3>Liste des blogs disponibles :</h3>
    <ul>
        <?php while ($user = $reponse->fetch()) { ?>
            <li>
                <a href="affichage.php?id=<?php echo $user['id']; ?>">
                    Blog de <?php echo htmlspecialchars($user['nom']); ?>
                </a>
            </li>
        <?php } ?>
    </ul>

    <hr>
    <p>
        <a href="inscription.php">S'inscrire</a> | 
        <a href="identification.php">Se connecter pour écrire</a>
    </p>
</body>
</html>