<?php
require 'config/connexion.php';

// Traitement de la suppression d'un livre
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_id'])) {
  $id = (int)$_POST['supprimer_id'];
  $stmt = $pdo->prepare("DELETE FROM livres WHERE id = :id");
  $stmt->execute(['id' => $id]);
  header('Location: gestion.php?msg=supprime');
  exit;
}

$stmt = $pdo->query("SELECT id, titre, auteur, nombre_exemplaire FROM livres ORDER BY titre ASC");
$livres = $stmt->fetchAll();

function e($str)
{
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gérer les livres - Bibliothèque en Ligne</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <header>
    <h1> Bibliothèque en Ligne</h1>
    <p>Gestion de la collection</p>
  </header>

  <nav class="main-nav">
    <a href="index.html">Accueil</a>
    <a href="gestion.php">Gérer les livres</a>
    <a href="wishlist.php">Ma liste de lecture</a>
  </nav>

  <main>
    <div class="page-actions">
      <h2>Collection de livres</h2>
      <a href="ajouter_livre.php" class="btn">+ Ajouter un livre</a>
    </div>

    <?php if ($msg === 'ajoute'): ?>
      <div class="alert-success">Livre ajouté avec succès.</div>
    <?php elseif ($msg === 'modifie'): ?>
      <div class="alert-success">Livre modifié avec succès.</div>
    <?php elseif ($msg === 'supprime'): ?>
      <div class="alert-success">Livre supprimé avec succès.</div>
    <?php endif; ?>

    <?php if (count($livres) === 0): ?>
      <p class="empty-msg">Aucun livre dans la collection pour le moment.</p>
    <?php else: ?>
      <table class="table-livres">
        <thead>
          <tr>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Exemplaires</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($livres as $livre): ?>
            <tr>
              <td><?= e($livre['titre']) ?></td>
              <td><?= e($livre['auteur']) ?></td>
              <td><?= (int)$livre['nombre_exemplaire'] ?></td>
              <td class="actions-cell">
                <a href="details.php?id=<?= (int)$livre['id'] ?>" class="btn btn-small">Voir</a>
                <a href="modifier_livre.php?id=<?= (int)$livre['id'] ?>" class="btn btn-small">Modifier</a>
                <form method="POST" onsubmit="return confirm('Supprimer ce livre définitivement ?');" style="display:inline;">
                  <input type="hidden" name="supprimer_id" value="<?= (int)$livre['id'] ?>">
                  <button type="submit" class="btn btn-small btn-remove">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>

  <footer>
    &copy; 2026 Bibliothèque en Ligne | <a href="index.html">Accueil</a> | <a href="gestion.php">Gérer les livres</a> | <a href="wishlist.php">Ma liste de lecture</a>
  </footer>

</body>

</html>