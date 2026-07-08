<?php
require 'config/connexion.php';

$erreurs = [];
$valeurs = ['titre' => '', 'auteur' => '', 'description' => '', 'maison_edition' => '', 'nombre_exemplaire' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $valeurs['titre'] = trim($_POST['titre'] ?? '');
  $valeurs['auteur'] = trim($_POST['auteur'] ?? '');
  $valeurs['description'] = trim($_POST['description'] ?? '');
  $valeurs['maison_edition'] = trim($_POST['maison_edition'] ?? '');
  $valeurs['nombre_exemplaire'] = trim($_POST['nombre_exemplaire'] ?? '');

  if ($valeurs['titre'] === '') {
    $erreurs[] = "Le titre est obligatoire.";
  }
  if ($valeurs['auteur'] === '') {
    $erreurs[] = "L'auteur est obligatoire.";
  }
  if ($valeurs['nombre_exemplaire'] === '' || !ctype_digit($valeurs['nombre_exemplaire'])) {
    $erreurs[] = "Le nombre d'exemplaires doit être un nombre entier positif.";
  }

  if (empty($erreurs)) {
    $stmt = $pdo->prepare(
      "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)
             VALUES (:titre, :auteur, :description, :maison_edition, :nombre_exemplaire)"
    );
    $stmt->execute([
      'titre' => $valeurs['titre'],
      'auteur' => $valeurs['auteur'],
      'description' => $valeurs['description'],
      'maison_edition' => $valeurs['maison_edition'],
      'nombre_exemplaire' => (int)$valeurs['nombre_exemplaire'],
    ]);
    header('Location: gestion.php?msg=ajoute');
    exit;
  }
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
  <title>Ajouter un livre - Bibliothèque en Ligne</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <header>
    <h1> Bibliothèque en Ligne</h1>
    <p>Ajouter un livre</p>
  </header>

  <nav class="main-nav">
    <a href="index.html">Accueil</a>
    <a href="gestion.php">Gérer les livres</a>
    <a href="wishlist.php">Ma liste de lecture</a>
  </nav>

  <main>
    <p><a href="gestion.php" class="btn">&larr; Retour à la collection</a></p>

    <section class="intro" style="margin-top:1.5rem;">
      <h2>Nouveau livre</h2>

      <?php if (!empty($erreurs)): ?>
        <div class="alert-error">
          <ul>
            <?php foreach ($erreurs as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="POST" class="form-livre">
        <label for="titre">Titre *</label>
        <input type="text" id="titre" name="titre" value="<?= e($valeurs['titre']) ?>" required>

        <label for="auteur">Auteur *</label>
        <input type="text" id="auteur" name="auteur" value="<?= e($valeurs['auteur']) ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($valeurs['description']) ?></textarea>

        <label for="maison_edition">Maison d'édition</label>
        <input type="text" id="maison_edition" name="maison_edition" value="<?= e($valeurs['maison_edition']) ?>">

        <label for="nombre_exemplaire">Nombre d'exemplaires *</label>
        <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" min="0" value="<?= e($valeurs['nombre_exemplaire']) ?>" required>

        <button type="submit" class="btn" style="margin-top:1rem;">Ajouter le livre</button>
      </form>
    </section>
  </main>

  <footer>
    &copy; 2026 Bibliothèque en Ligne | <a href="index.html">Accueil</a> | <a href="gestion.php">Gérer les livres</a> | <a href="wishlist.php">Ma liste de lecture</a>
  </footer>

</body>

</html>