<?php
session_start();

// Si l'utilisateur n'est pas connecté, on le renvoie à l'identification
if (!isset($_SESSION['user_id'])) {
    header('Location: identification.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rédiger un article</title>
</head>
<body>
    <h2>Bienvenue <?php echo htmlspecialchars($_SESSION['user_nom']); ?>, rédigez votre article</h2>
    
    <form action="stockage.php" method="POST">
        <input type="text" name="titre" placeholder="Titre de l'article" required style="width: 300px;"><br><br>
        
        <input type="text" name="categorie" placeholder="Catégorie (ex: Sport, Tech...)" required><br><br>
        
        <textarea name="contenu" placeholder="Écrivez votre contenu ici..." rows="10" cols="50" required></textarea><br><br>
        
        <button type="submit">Publier l'article</button>
    </form>
    
    <br>
    <a href="index.php">Retour à l'accueil</a> | <a href="logout.php">Se déconnecter</a>
</body>
</html>