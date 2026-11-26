<?php
require_once('head.php');
require_once('header.php');


const PASSWORD_MIN_LENGTH = 8;

if (isset($_POST['pseudo'])) {
  $pseudo = $_POST['pseudo'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  if (empty($pseudo) || empty($email) || empty($password)) {

    $alertError = "Merci de remplir tous les champs";

  } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {

    $alertError = "Merci de renseigner une afresse email valide";

  } elseif (mb_strlen($password) < PASSWORD_MIN_LENGTH) {

    $alertError = "Le mot de passe doit contenir au moins ". PASSWORD_MIN_LENGTH. " caractères !";

  } else {

    try {

      $request = $db->prepare('SELECT * FROM user WHERE user_email = ? OR user_pseudo = ?');
      $request->execute([$email, $pseudo]);
      $user = $request->fetch();

      if($user) {

        $alertError = "Un compte existe déjà avec ce pseudo ou email !";

      } else {

        $id = bin2hex(random_bytes(4));

        $pwdHash = password_hash($password, PASSWORD_DEFAULT);

        $request = $db->prepare('INSERT INTO user (
          user_id, 
          user_pseudo, 
          user_email, 
          user_password) 
        VALUES (?, ?, ?, ?)');

        $request->execute([$id, $pseudo, $email, $pwdHash]);

        $_SESSION['user'] = [
          'id' => $id,
          'pseudo' => $pseudo,
          'is_admin' => 0

        ];

        header('Location: index.php');
        exit;

      }

    } catch (PDOException $e) {
      echo 'Erreur : ' . $e->getMessage();
    } 
  
  }
} 


require_once('alert.php');
?>

<main class="container">
  <h1>Création de compte</h1>

  <form action="" method="post">
    <div class="form-group">
      <label for="pseudo">Pseudo</label>
      <input type="text" class="form-control" name="pseudo" id="pseudo">
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" class="form-control" name="email" id="email">
    </div>

    <div class="form-group">
      <label for="password">Mot de passe</label>
      <input type="password" class="form-control" name="password" id="password">
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
  </form>




</main>

<?php
require_once('footer.php');
?>