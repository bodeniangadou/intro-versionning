
<?php
session_start();
include('db.php');

// On vérifie que l'utilisateur est connecté et que les données sont envoyées
if (isset($_SESSION['user_id']) && !empty($_POST['titre']) && !empty($_POST['contenu'])) {
    
    $titre = $_POST['titre'];
    $categorie = $_POST['categorie'];
    $contenu = $_POST['contenu'];
    $id_auteur = $_SESSION['user_id']; // On récupère l'ID de celui qui est connecté

    $req = $pdo->prepare('INSERT INTO articles(titre, categorie, contenu, id_user) VALUES(?, ?, ?, ?)');
    $req->execute([$titre, $categorie, $contenu, $id_auteur]);

    echo "Votre article a bien été enregistré !";
    echo "<br><a href='index.php'>Voir tous les blogs</a>";
} else {
    echo "Une erreur est survenue ou vous n'êtes pas connecté.";
}
?>