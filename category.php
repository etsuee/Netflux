<?php
require_once('head.php');

if (!isset($_SESSION['user']) || empty($_SESSION['user']['is_admin'] )) {
  header('Location: index.php');
  exit;
}

require_once('header.php');

require('alert.php');
?>







<?php
require_once('footer.php');
?>