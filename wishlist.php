<?php
require 'config/connexion.php';

// Traitement de la suppression d'un livre de la liste
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['retirer_id']) && isset($_SESSION['lecteur_id'])) {
  $id_livre = (int)$_POST['retirer_id'];
  $stmt = $pdo->prepare("DELETE FROM liste_lecture WHERE id_livre = :id_livre AND id_lecteur = :id_lecteur");
  $stmt->execute(['id_livre' => $id_livre, 'id_lecteur' => $_SESSION['lecteur_id']]);
  header('Location: wishlist.php');
  exit;
}

$livres = [];
if (isset($_SESSION['lecteur_id'])) {
  $sql = "SELECT l.id, l.titre, l.auteur, ll.date_emprunt
            FROM liste_lecture ll
            JOIN livres l ON l.id = ll.id_livre
            WHERE ll.id_lecteur = :id_lecteur
            ORDER BY ll.date_emprunt DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute(['id_lecteur' => $_SESSION['lecteur_id']]);
  $livres = $stmt->fetchAll();
}

function e($str)
{
  return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ma liste de lecture - Bibliothèque en Ligne</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <header>
    <h1>📚 Bibliothèque en Ligne</h1>
    <p>Ma liste de lecture</p>
  </header>

  <nav class="main-nav">
    <a href="index.html">Accueil</a>
    <a href="gestion.php">Gérer les livres</a>
    <a href="wishlist.php">Ma liste de lecture</a>
  </nav>

  <main>
    <p><a href="index.html" class="btn">&larr; Retour à l'accueil</a></p>

    <h2 style="margin-top:1.5rem; color:var(--primary-dark);">Mes livres à lire</h2>

    <?php if (!isset($_SESSION['lecteur_id'])): ?>
      <p class="empty-msg">
        Vous n'êtes pas encore identifié. Ajoutez un livre depuis sa page de détails pour renseigner votre nom et email, votre liste apparaîtra ensuite ici.
      </p>
    <?php elseif (count($livres) === 0): ?>
      <p class="empty-msg">Votre liste de lecture est vide pour le moment.</p>
    <?php else: ?>
      <div class="book-list">
        <?php foreach ($livres as $livre): ?>
          <div class="book-card">
            <h3><?= e($livre['titre']) ?></h3>
            <p class="auteur">par <?= e($livre['auteur']) ?></p>
            <p style="font-size:0.85rem; color:var(--text-light);">
              Ajouté le <?= date('d/m/Y', strtotime($livre['date_emprunt'])) ?>
            </p>
            <form method="POST" style="margin-top:0.5rem;">
              <input type="hidden" name="retirer_id" value="<?= (int)$livre['id'] ?>">
              <button type="submit" class="btn btn-remove">Retirer de ma liste</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <footer>
    &copy; 2026 Bibliothèque en Ligne | <a href="index.html">Accueil</a> | <a href="gestion.php">Gérer les livres</a> | <a href="wishlist.php">Ma liste de lecture</a>
  </footer>

</body>

</html>