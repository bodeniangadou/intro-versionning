<?php
include('db.php');

// On récupère l'ID de l'utilisateur choisi via l'URL
if (isset($_GET['id'])) {
    $id_auteur = $_GET['id'];

    // 1. On récupère les infos de l'auteur pour le titre
    $reqUser = $pdo->prepare('SELECT nom FROM user WHERE id = ?');
    $reqUser->execute([$id_auteur]);
    $auteur = $reqUser->fetch();

    if (!$auteur) {
        die("Cet utilisateur n'existe pas.");
    }

    // 2. On récupère tous ses articles
    $reqArticles = $pdo->prepare('SELECT * FROM articles WHERE id_user = ? ORDER BY id DESC');
    $reqArticles->execute([$id_auteur]);
} else {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog de <?php echo htmlspecialchars($auteur['nom']); ?></title>
</head>
<body>
    <h1>Les articles de <?php echo htmlspecialchars($auteur['nom']); ?></h1>
    <a href="index.php">Retour à l'accueil</a>
    <hr>

    <?php 
    $nbArticles = 0;
    while ($article = $reqArticles->fetch()) { 
        $nbArticles++;
    ?>
        <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px;">
            <h2><?php echo htmlspecialchars($article['titre']); ?></h2>
            <p><em>Catégorie : <?php echo htmlspecialchars($article['categorie']); ?></em></p>
            <p><?php echo nl2br(htmlspecialchars($article['contenu'])); ?></p>
        </div>
    <?php } 
    
    if ($nbArticles == 0) {
        echo "<p>Cet utilisateur n'a pas encore écrit d'article.</p>";
    }
    ?>
</body>
</html>