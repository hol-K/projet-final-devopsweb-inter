<?php
require 'config/connexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$livre = null;
$message = '';
$erreurs = [];

if ($id > 0) {
  $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = :id");
  $stmt->execute(['id' => $id]);
  $livre = $stmt->fetch();
}

// Traitement de l'ajout à la liste de lecture
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_wishlist'])) {

  // Si aucun lecteur identifié en session, on doit récupérer nom/prénom/email du formulaire
  if (!isset($_SESSION['lecteur_id'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom === '' || $prenom === '' || $email === '') {
      $erreurs[] = "Merci de renseigner votre nom, prénom et email pour continuer.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $erreurs[] = "L'adresse email n'est pas valide.";
    }

    if (empty($erreurs)) {
      // On cherche si ce lecteur existe déjà (par email)
      $stmt = $pdo->prepare("SELECT id FROM lecteurs WHERE email = :email");
      $stmt->execute(['email' => $email]);
      $lecteur = $stmt->fetch();

      if ($lecteur) {
        $id_lecteur = $lecteur['id'];
      } else {
        $stmt = $pdo->prepare("INSERT INTO lecteurs (nom, prenom, email) VALUES (:nom, :prenom, :email)");
        $stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'email' => $email]);
        $id_lecteur = $pdo->lastInsertId();
      }

      $_SESSION['lecteur_id'] = $id_lecteur;
      $_SESSION['lecteur_prenom'] = $prenom;
    }
  }

  // Si on a bien un lecteur en session (nouveau ou déjà existant), on ajoute le livre
  if (empty($erreurs) && isset($_SESSION['lecteur_id'])) {
    $id_lecteur = $_SESSION['lecteur_id'];

    $stmt = $pdo->prepare("SELECT * FROM liste_lecture WHERE id_livre = :id_livre AND id_lecteur = :id_lecteur");
    $stmt->execute(['id_livre' => $id, 'id_lecteur' => $id_lecteur]);

    if ($stmt->fetch()) {
      $message = "Ce livre est déjà dans votre liste de lecture.";
    } else {
      $stmt = $pdo->prepare("INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt) VALUES (:id_livre, :id_lecteur, CURDATE())");
      $stmt->execute(['id_livre' => $id, 'id_lecteur' => $id_lecteur]);
      $message = "Livre ajouté à votre liste de lecture !";
    }
  }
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
  <title><?= $livre ? e($livre['titre']) : 'Livre introuvable' ?> - Bibliothèque en Ligne</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <header>
    <h1>Bibliothèque en Ligne</h1>
    <p>Détails du livre</p>
  </header>

  <nav class="main-nav">
    <a href="index.html">Accueil</a>
    <a href="gestion.php">Gérer les livres</a>
    <a href="wishlist.php">Ma liste de lecture</a>
  </nav>

  <main>
    <p><a href="index.html" class="btn">&larr; Retour à l'accueil</a></p>

    <?php if (!$livre): ?>
      <p class="empty-msg" style="margin-top:1.5rem;">Livre introuvable.</p>
    <?php else: ?>

      <?php if (isset($_SESSION['lecteur_prenom'])): ?>
        <p style="margin-top:1rem; color:var(--text-light); font-size:0.9rem;">
          Connecté en tant que <?= e($_SESSION['lecteur_prenom']) ?>
        </p>
      <?php endif; ?>

      <?php if (!empty($erreurs)): ?>
        <div class="alert-error">
          <ul>
            <?php foreach ($erreurs as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($message): ?>
        <div class="alert-success" style="margin-top:1rem;">
          <?= e($message) ?>
        </div>
      <?php endif; ?>

      <section class="intro" style="margin-top:1.5rem;">
        <h2><?= e($livre['titre']) ?></h2>
        <p class="auteur">par <?= e($livre['auteur']) ?></p>
        <p style="margin-top:1rem;"><?= e($livre['description']) ?></p>
        <p style="margin-top:1rem;">
          <strong>Maison d'édition :</strong> <?= e($livre['maison_edition']) ?><br>
          <strong>Exemplaires disponibles :</strong> <?= (int)$livre['nombre_exemplaire'] ?>
        </p>

        <form method="POST" class="form-livre" style="margin-top:1.5rem;">
          <input type="hidden" name="ajouter_wishlist" value="1">

          <?php if (!isset($_SESSION['lecteur_id'])): ?>
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" required>

            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" required>

            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
          <?php endif; ?>

          <button type="submit" class="btn" style="margin-top:1rem;">Ajouter à ma liste de lecture</button>
        </form>
      </section>

    <?php endif; ?>
  </main>

  <footer>
    &copy; 2026 Bibliothèque en Ligne | <a href="index.html">Accueil</a> | <a href="gestion.php">Gérer les livres</a> | <a href="wishlist.php">Ma liste de lecture</a>
  </footer>

</body>

</html>