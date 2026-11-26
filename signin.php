<?php
require_once('head.php');
require_once('header.php');

if(isset($_POST['email'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  if(empty($email) || empty($password)) {
    $alertError = "Merci de remplir tous les champs";
  } else {
    try {

      $request = $db->prepare('SELECT * FROM user WHERE user_email = ?');
      $request->execute([$email]);
      $user = $request->fetch();

      if(!$user || !password_verify($password, $user['user_password'])) {

        $alertError = "Email ou mot de passe incorrect";

      } else {

        $_SESSION['user'] = [
          'id' => $user['user_id'],
          'pseudo' => $user['user_pseudo'],
          'is_admin' => $user['user_is_admin']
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
  <h1>Connexion</h1>

  <form action="" method="post">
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