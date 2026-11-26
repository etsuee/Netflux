<?php
require_once('head.php');
require_once('header.php');


if (!isset($_SESSION['user'])) {

header('Location: signin.php');
exit;

}

  try { 

    $request = $db->query('SELECT * FROM movie');

    $movies = $request->fetchAll();

    $nbMovies = count($movies);

    $plus = $nbMovies > 1 ? 's' : '';

    $alertSuccess = "$nbMovies film$plus";

  } catch (PDOException $e) { 
      echo "Erreur : " . $e->getMessage();

      $alertError = "Echec de la récuperation des films";
  }

  if (isset($_GET['deleted'])) {
    $alertSuccess = "Le film a bien été supprimé";
  }

  include_once('alert.php');
?>

<main class="container">
  <h1>Liste des films</h1>


  <div style="display: flex; flex-wrap; justify-content: space-between;">

    <?php foreach ($movies as $movie) { ?>

      <div class="card" style="width: 18rem;">
        <img class="card-img-top" src="public/picture/<?= ($movie["movie_picture"]) ?>" alt="">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($movie["movie_title"]) ?></h5>
          <p class="card-text"><?= htmlspecialchars($movie["movie_summary"]) ?></p>
          <a href="details.php?id=<?= $movie['movie_id'] ?>" class="btn btn-primary">Consulter</a>
        </div>
      </div>

    <?php } ?>

  </div>

</main>



<?php
require_once('footer.php');
?>