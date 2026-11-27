<?php
require_once('head.php');

if (!isset($_SESSION['user']) || empty($_SESSION['user']['is_admin'] )) {
  header('Location: index.php');
  exit;
}

$editCategory = null;
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);

if (isset($_GET['updated'])) {
  $alertSuccess = "La catégorie a bien été modifiée";
}

try {

  // Ajout
  if (isset($_POST['add'])) {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
      $alertError = "Le nom est obligatoire";
    } else {
      $check = $db->prepare('SELECT category_id FROM category WHERE category_name = ?');
      $check->execute([$name]);

      if ($check->fetch()) {
        $alertError = "Cette catégorie existe déjà";
      } else {
        $insert = $db->prepare('INSERT INTO category (category_name) VALUES (?)');
        $insert->execute([$name]);
        $alertSuccess = "La catégorie a bien été ajoutée";
      }
    }
  }

  // modification
  if (isset($_POST['update']) && $editId) {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
      $alertError = "Le nom est obligatoire";
    } else {
      // doublon, en excluant la catégorie qu'on modifie
      $check = $db->prepare('SELECT category_id FROM category WHERE category_name = ? AND category_id != ?');
      $check->execute([$name, $editId]);

      if ($check->fetch()) {
        $alertError = "Cette catégorie existe déjà";
      } else {
        $update = $db->prepare('UPDATE category SET category_name = ? WHERE category_id = ?');
        $update->execute([$name, $editId]);
        header('Location: category.php?updated=1');
        exit;
      }
    }
  }

  // archive
  if (isset($_POST['archive'])) {
    $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);

    if ($categoryId) {
      $archive = $db->prepare('UPDATE category SET category_is_archived = 1 WHERE category_id = ?');
      $archive->execute([$categoryId]);
      $alertSuccess = "La catégorie a bien été archivée";
    }
  }

  if ($editId) {
    $request = $db->prepare('SELECT * FROM category WHERE category_id = ?');
    $request->execute([$editId]);
    $editCategory = $request->fetch();

    if (!$editCategory) {
      $alertError = "Catégorie introuvable";
    }
  }

  $categories = $db->query('SELECT * FROM category ORDER BY category_name')->fetchAll();

} catch (PDOException $e) {
  $alertError = "Erreur : " . $e->getMessage();
  $categories = [];
}


require_once('header.php');
require('alert.php');
?>



<main class="container">
  <h1>Gestion des catégories</h1>

  <!-- Formulaire ajout / modification -->
  <form action="" method="post">
    <label for="name">Nom</label>
    <input type="text" name="name" id="name" class="form-control"
           value="<?= $editCategory ? htmlspecialchars($editCategory['category_name']) : '' ?>" required>

    <button type="submit" name="<?= $editCategory ? 'update' : 'add' ?>" class="btn btn-primary">
      <?= $editCategory ? 'Enregistrer les modifications' : 'Ajouter' ?>
    </button>

    <?php if ($editCategory) { ?>
      <a href="category.php">Annuler</a>
    <?php } ?>
  </form>

  <!-- Liste -->
  <table class="table">
    <thead>
      <tr><th>Nom</th><th>Statut</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $category) { ?>
        <tr>
          <td><?= htmlspecialchars($category['category_name']) ?></td>
          <td><?= $category['category_is_archived'] === 1 ? 'Archivée' : 'Active' ?></td>
          <td>
            <a href="category.php?edit=<?= (int) $category['category_id'] ?>">Modifier</a>

            <?php if ($category['category_is_archived'] === 0) { ?>
              <form action="" method="post" style="display:inline">
                <input type="hidden" name="category_id" value="<?= $category['category_id'] ?>">
                <button type="submit" name="archive">Archiver</button>
              </form>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</main>


<?php
require_once('footer.php');
?>