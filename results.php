<?php
require 'config/connexion.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$type = isset($_GET['type']) && $_GET['type'] === 'auteur' ? 'auteur' : 'titre';

$livres = [];

if ($q !== '') {
  $colonne = $type === 'auteur' ? 'auteur' : 'titre';
  $sql = "SELECT id, titre, auteur FROM livres WHERE $colonne LIKE :recherche ORDER BY titre ASC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute(['recherche' => '%' . $q . '%']);
  $livres = $stmt->fetchAll();
}

function e($str)
{
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Résultats de recherche - Bibliothèque en Ligne</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <header>
    <h1> Bibliothèque en Ligne</h1>
    <p>Résultats de recherche</p>
  </header>

  <nav class="main-nav">
    <a href="index.html">Accueil</a>
    <a href="gestion.php">Gérer les livres</a>
    <a href="wishlist.php">Ma liste de lecture</a>
  </nav>

  <main>
    <p><a href="index.html" class="btn">&larr; Nouvelle recherche</a></p>

    <h2 style="margin-top:1.5rem; color:var(--primary-dark);">
      Résultats pour « <?= e($q) ?> » (<?= $type === 'auteur' ? 'auteur' : 'titre' ?>)
    </h2>

    <?php if ($q === ''): ?>
      <p class="empty-msg">Aucun terme de recherche fourni.</p>
    <?php elseif (count($livres) === 0): ?>
      <p class="empty-msg">Aucun livre trouvé pour cette recherche.</p>
    <?php else: ?>
      <div class="book-list">
        <?php foreach ($livres as $livre): ?>
          <div class="book-card">
            <h3><?= e($livre['titre']) ?></h3>
            <p class="auteur">par <?= e($livre['auteur']) ?></p>
            <a href="details.php?id=<?= (int)$livre['id'] ?>" class="btn">Voir les détails</a>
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