<?php
session_start();
require 'db_coonect.php';

if (isset($_GET['code'])) {
    // Échanger le code contre un token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);

    // Récupérer les infos de l’utilisateur
    $google_service = new Google_Service_Oauth2($client);
    $data = $google_service->userinfo->get();

    $email = $data['email'];
    $username = $data['name'];

    // Vérifier si l'utilisateur existe déjà
    $stmt = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        // Nouvel utilisateur -> on l’ajoute
        $insert = $conn->prepare("INSERT INTO utilisateurs (username, email, password) VALUES (?, ?, ?)");
        $nullPassword = null; // pas de mot de passe pour Google
        $insert->bind_param("sss", $username, $email, $nullPassword);
        $insert->execute();
        $insert->close();
    }

    // Stocker les infos dans la session
    $_SESSION['email'] = $email;
    $_SESSION['username'] = $username;

    echo "<script>
            alert('✅ Connecté avec Google ($email)');
            window.location.href = 'accueil.php';
          </script>";
} else {
    echo "❌ Erreur lors de la connexion avec Google.";
}
?>
