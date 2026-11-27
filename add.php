<?php
require_once('head.php');
require_once('header.php');

if (!isset($_SESSION['user'])) {

header('Location: signin.php');
exit;

}


if (isset($_POST['title'])) {  

  $title        = $_POST['title'];
  $summary      = $_POST['summary'];
  $year         = $_POST['year'];
  $time         = $_POST['time'];
  $trailer      = $_POST['trailer'];
  $category     = $_POST['category'];

  if (
    empty($title)   || 
    empty($summary) || 
    empty($year)    || 
    empty($time)    || 
    empty($trailer) ||
    empty($category)) {

      $alertError = 'Merci de remplir tous les champs';
 
  } else {

    try {

      $file = null;

      if (!empty($_FILES['picture']['name'])) {

        $imageFileType = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));
        $targetDir = "public/picture/";
        $fileName = bin2hex(random_bytes(4)) .".". $imageFileType;
        $targetFile = $targetDir . $fileName;  

        if ($_FILES['picture']['error'] !== UPLOAD_ERR_OK) {

          $alertError = "Une erreur est survenue lors de l'envoi de votre image";

        } elseif ($_FILES['picture']['size'] > 500000) {

          $alertError = "Le fichier est trop volumineux (max 500Ko)";

        } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'webp'], true)) {

          $alertError = "Seul les fichiers JPG, JPEG ou PNG sont acceptés";

        } elseif (getimagesize($_FILES['picture']['tmp_name']) === false) {

          $alertError = "Le fichier n'est pas une image";

        } elseif (file_exists($targetFile)) {

          $alertError = "Un fichier du même nom existe déjà";

        } elseif (move_uploaded_file($_FILES['picture']['tmp_name'], $targetFile)) {

          $file = $fileName;

        } else {

          $alertError = "Une erreur est survenue lors de l'envoi de votre image";

        }

      }

      if (!$alertError) {

        $request = $db->prepare('INSERT INTO movie (
        movie_title, 
        movie_summary, 
        movie_year, 
        movie_time, 
        movie_trailer, 
        movie_picture, 
        id_category) 
      VALUES(?, ?, ?, ?, ?, ?, ?)');

      $request->execute([
        $title,
        $summary,
        $year,
        $time,
        $trailer,
        $file,
        $category
      ]);

        $alertSuccess = "Votre film $title a bien été ajouté !";

      }

      

    } catch (PDOException $e) {
      echo 'Erreur : '. $e->getMessage();
      $alertError = "Une erreur est survenue lors de l'ajout de votre film";
    }
  }
}


try { 
  $request = $db->query('SELECT * FROM category WHERE category_is_archived = 0');
  $categories = $request->fetchAll();

} catch (PDOException $e) { 
    echo "Erreur : " . $e->getMessage();
    $alertError = "Impossible de rechercher les categories pour le moment";
}

require_once('alert.php');

?>

<main class="container">
  <h1>Ajouter un film</h1>

  <form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label for="title">Nom du film</label>
      <input type="text" class="form-control" name="title" id="title">
    </div>

    <div class="form-group">
      <label for="summary">Résumé</label>
      <input type="text" class="form-control" name="summary" id="summary">
    </div>

    <div class="form-group">
      <label for="year">Année</label>
      <input type="number" class="form-control" name="year" id="year">
    </div>

    <div class="form-group">
      <label for="time">Durée du film</label>
      <input type="time" class="form-control" name="time" id="time">
    </div>

    <div class="form-group">
      <label for="picture">Affiche du film</label>
      <input type="file" class="form-control" name="picture" id="picture">
    </div>

    <div class="form-group">
      <label for="trailer">Bande annonce</label>
      <input type="text" class="form-control" name="trailer" id="trailer">
    </div>

    <div class="form-group">
      <label for="category">Categorie</label>
      <select class="form-control" name="category" id="category">
        <option value="">Choisissez une categorie</option>
        <?php foreach ($categories as $category) { ?>
          <option value = "<?= $category['category_id'] ?> " >  
            <?= $category['category_name'] ?>
        </option>
        <?php } ?>
     
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
  </form>
</main>

<?php
require_once('footer.php');
?>