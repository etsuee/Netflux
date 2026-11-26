<?php
require_once('head.php');
require_once('header.php');

if (!isset($_SESSION['user'])) {

header('Location:signin.php');
exit;

}

$movie = false;
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null) {

  $alertError = "Identifiant invalide";

} else {

  try {

    // Traitement POST - Formulaire rank
    if (isset($_POST['update_rank'])) {
      $rank = filter_var($_POST['rank'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5]
      ]);

      if ($rank === false || $rank === null) {  

        $alertError = "La note doit être un nombre entier entre 1 et 5";

      } else {

        $update = $db->prepare('UPDATE movie SET movie_rank = ? WHERE movie_id= ?');
        $update->execute([$rank, $id]);
        $alertSuccess = "La note a bien été enregistré";

      }
    }

    // Traiement POST - formulaire vu/non vu
    if (isset($_POST['toggle_is_watched'])) { 
      $update = $db->prepare('UPDATE movie SET movie_is_watched = 1 - movie_is_watched  WHERE movie_id = ?');
      $update->execute([$id]);
      $alertSuccess = "Le statut a bien été modifié";
    }


    $request = $db->prepare('SELECT movie.*,category.category_name 
      FROM category 
      JOIN movie ON category.category_id = movie.id_category 
      WHERE movie_id = ?');

    $request->execute([$id]);

    $movie = $request->fetch(); 

    if (!$movie) {
      $alertError = "Film introuvablle";
    }

  } catch (PDOException $e) {
    $alertError =  "Erreur : " . $e->getMessage();
  }

} 


// if (isset($_GET['id'])) {
//   $id = $_GET['id'];


//   $alertSuccess = "L'id a bien été recupéré";

//   try { 

//     $request = $db->prepare('SELECT movie.*,category.category_name FROM category  JOIN 
//     movie ON category.category_id = movie.id_category WHERE movie_id = ?');
//     $request->execute([$id]);
//     $movie = $request->fetch();

//   } catch (PDOException $e) { 
//     echo "Erreur : " . $e->getMessage();
//   } 
// } else {
//   $alertError = "L'id n'a pas pu être récupére";
// }


require('alert.php');

?>




<main class="container">

  <?php if ($movie) { ?>

    <h1><?= htmlspecialchars($movie['movie_title']) ?></h1>

    <div>

      <?php if($movie['movie_picture'] != null) { ?>
        <img src="public/picture/<?= htmlspecialchars($movie["movie_picture"]) ?>" alt="">
      <?php } else { ?>
        <img src="public/picture/default.webp" alt="">
      <?php } ?>

      <p>Titre : <?= htmlspecialchars($movie['movie_title']) ?></p>
      <p>Année : <?= htmlspecialchars($movie['movie_year']) ?></p>  
      <p>Durée : <?= htmlspecialchars($movie['movie_time']) ?></p>  
      <p>Catégorie : <?= htmlspecialchars($movie['category_name']) ?></p>

      <p>Statut : <?= $movie['movie_is_watched'] === 1 ? 'Vu' : 'Non vu' ?></p>

      <p>
        <?php if ($movie['movie_rank'] === 0) { ?>
          Pas de note
        <?php } else { ?>
          <?php for ($i = 1; $i <= 5; $i++) { 
            if ($i  <= $movie['movie_rank']) {
              echo'★';
            } else {
              echo'☆';
            }
          } ?>
        <?php } ?> 
      </p>
       

      <!-- form rank -->
      <form action="" method="post">
        <div class="form-group">
          <label for="rank">Note</label>

          <select class="form-control" name="rank" id="rank">
            <?php for ($i = 1; $i <= 5; $i++) { ?>
              <option value="<?= $i ?>" <?= $i === $movie['movie_rank'] ? 'selected' : ''?>> 

                <?= $i ?> 

              </option>
            <?php } ?>
          </select>
        </div>

        <button type="submit" name="update_rank" class="btn btn-primary">Enregistrer la note</button>
      </form>

       <!-- form is watched -->
      <form action="" method="post">
        <button type="submit" name="toggle_is_watched" class="btn btn-primary"> 
          <?= $movie['movie_is_watched'] === 1  ? 'Marquer comme non vu' : 'Marquer comme vu' ?>
        </button>
      </form>





      

      <div class="embed-responsive embed-responsive-16by9">

        <?php if ($movie['movie_trailer'] != null) { ?>
          <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/<?= htmlspecialchars($movie['movie_trailer'])?>" allowfullscreen></iframe>
        <?php } ?>

      </div>

    </div>

  <?php } ?>

</main>

<?php
require_once('footer.php');
?>