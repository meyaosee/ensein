<?php
// ============================
// Fichier: rendezvous.php
// ============================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecole";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Connexion échouée : " . $conn->connect_error);
}

$name    = $conn->real_escape_string($_POST['name'] ?? '');
$email   = $conn->real_escape_string($_POST['email'] ?? '');
$date    = $conn->real_escape_string($_POST['date'] ?? '');
$message = $conn->real_escape_string($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($date) || empty($message)) {
    echo "❌ Tous les champs sont requis.";
    exit;
}

$sql = "INSERT INTO rendezvous (name, email, date_rdv, message, created_at)
        VALUES ('$name', '$email', '$date', '$message', NOW())";

if ($conn->query($sql)) {
    echo "✅ Votre rendez-vous a été enregistré avec succès !";
} else {
    echo "❌ Erreur : " . $conn->error;
}

$conn->close();
?>