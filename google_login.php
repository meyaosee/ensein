<?php
require 'db_connect.php';

// Génère l’URL de connexion Google
$google_login_url = $client->createAuthUrl();

// Redirige vers Google
header("Location: " . $google_login_url);
exit();
?>
