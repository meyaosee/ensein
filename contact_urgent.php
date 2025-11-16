<?php
// ============================
// Fichier: contact_urgence.php
// ============================

// Paramètres de connexion MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecole"; // Remplace par le nom de ta base

// Création de la connexion
$conn = new mysqli($host, $user, $pass, $db);

// Vérification
if ($conn->connect_error) {
    die("❌ Connexion échouée : " . $conn->connect_error);
}

// Récupération des données POST
$name    = $conn->real_escape_string($_POST['name'] ?? '');
$email   = $conn->real_escape_string($_POST['email'] ?? '');
$message = $conn->real_escape_string($_POST['message'] ?? '');

// Validation simple
if (empty($name) || empty($email) || empty($message)) {
    echo "❌ Tous les champs sont requis.";
    exit;
}

// Requête d’insertion
$sql = "INSERT INTO contact_urgence (name, email, message, created_at)
        VALUES ('$name', '$email', '$message', NOW())";

if ($conn->query($sql)) {
    echo "✅ Votre contact d'urgence a été envoyé avec succès !";
} else {
    echo "❌ Erreur : " . $conn->error;
}

$conn->close();
?>
