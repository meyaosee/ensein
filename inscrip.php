<?php
// ===============================
// 🔹 DÉMARRAGE DE LA SESSION
// ===============================
session_start();

// ===============================
// 🔹 CONFIGURATION BASE DE DONNÉES
// ===============================
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "ecole";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

// ===============================
// 🔹 TRAITEMENT DU FORMULAIRE
// ===============================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupération et nettoyage des champs
    $prenom = trim($_POST["prenom"]);
    $prenom2 = trim($_POST["prenom2"]);
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $sport = trim($_POST["sport"]);
    $telephone = trim($_POST["telephone"]);
    $langues = $_POST["langues"];
    $niveau = $_POST["niveau"];
    $option = $_POST["option"];
    $date_naissance = $_POST["date_naissance"];
    $parent_nom = trim($_POST["parent_nom"]);
    $parent_prenom = trim($_POST["parent_prenom"]);
    $parent_tel = trim($_POST["parent_tel"]);
    $parent_email = trim($_POST["parent_email"]);
    $adresse = trim($_POST["adresse"]);
    $lieu = trim($_POST["lieu"]);
    $garderie = $_POST["garderie"];
    $horaires_garderie = trim($_POST["horaires_garderie"]);
    $message = trim($_POST["message"]);

    // ===============================
    // 🔹 GESTION DES FICHIERS
    // ===============================
    $uploads_dir = 'uploads/';
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0755, true);
    }

    // Photo de l'élève
    $photo_eleve = null;
    if (isset($_FILES["photo_eleve"]) && $_FILES["photo_eleve"]["error"] == 0) {
        $ext = pathinfo($_FILES["photo_eleve"]["name"], PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), ['jpg','jpeg','png'])) {
            $photo_eleve = $uploads_dir . time() . '_photo.' . $ext;
            move_uploaded_file($_FILES["photo_eleve"]["tmp_name"], $photo_eleve);
        } else {
            echo "<script>alert('❌ Format photo invalide (jpg, jpeg, png)'); window.history.back();</script>";
            exit;
        }
    }

    // Relevé de notes
    $releve_notes = null;
    if (isset($_FILES["releve_notes"]) && $_FILES["releve_notes"]["error"] == 0) {
        $ext = pathinfo($_FILES["releve_notes"]["name"], PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), ['jpg','jpeg','png','pdf'])) {
            $releve_notes = $uploads_dir . time() . '_releve.' . $ext;
            move_uploaded_file($_FILES["releve_notes"]["tmp_name"], $releve_notes);
        } else {
            echo "<script>alert('❌ Format relevé invalide (jpg, png, pdf)'); window.history.back();</script>";
            exit;
        }
    }

    // ===============================
    // 🔹 INSERTION DANS LA BASE DE DONNÉES
    // ===============================
    $stmt = $conn->prepare("INSERT INTO inscriptions 
        (prenom, prenom2, nom, email, sport, telephone, langues, niveau, option_souhaitee, date_naissance,
        parent_nom, parent_prenom, parent_tel, parent_email, adresse, lieu, garderie, horaires_garderie, message,
        photo_eleve, releve_notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssssssssssssssss",
        $prenom, $prenom2, $nom, $email, $sport, $telephone, $langues, $niveau, $option, $date_naissance,
        $parent_nom, $parent_prenom, $parent_tel, $parent_email, $adresse, $lieu, $garderie, $horaires_garderie, $message,
        $photo_eleve, $releve_notes
    );

    if ($stmt->execute()) {
        echo "<h2>✅ Inscription réussie !</h2>";
        if ($photo_eleve) {
            echo "<p>Photo de l'élève :</p><img src='".htmlspecialchars($photo_eleve)."' style='max-width:200px;'><br>";
        }
        if ($releve_notes) {
            echo "<p>Relevé de notes : <a href='".htmlspecialchars($releve_notes)."' target='_blank'>Télécharger</a></p>";
        }
        echo "<p><a href='index.html'>Retour à l'accueil</a></p>";
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
