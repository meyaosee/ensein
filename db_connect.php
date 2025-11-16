<?php
// ===============================
// 🔹 CONFIGURATION BASE DE DONNÉES
// ===============================
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "ecole";

// Connexion à la base
$conn = new mysqli($servername, $username_db, $password_db, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// ===============================
// 🔹 CONFIGURATION GOOGLE API
// ===============================
require_once 'vendor/autoload.php'; // Assure-toi d'avoir installé la librairie Google API Client via Composer

$client = new Google_Client();
$client->setClientId("TA_CLIENT_ID.apps.googleusercontent.com");
$client->setClientSecret("TON_CLIENT_SECRET");
$client->setRedirectUri("http://localhost/ton_projet/google_callback.php");
$client->addScope("email");
$client->addScope("profile");
