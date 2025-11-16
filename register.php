<?php
// ================================
// CONFIG BDD
// ================================
$servername = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "ecole";

$conn = new mysqli($servername, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// ================================
// TRAITEMENT DU FORMULAIRE
// ================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération & nettoyage
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Vérifier champs vides
    if ($username === '' || $email === '' || $password === '' || $confirm_password === '') {
        echo "<script>alert('❌ Tous les champs sont obligatoires.'); window.history.back();</script>";
        exit;
    }

    // Vérifier format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('❌ Adresse e-mail invalide.'); window.history.back();</script>";
        exit;
    }

    // Vérifier mot de passe / confirmation
    if ($password !== $confirm_password) {
        echo "<script>alert('❌ Les mots de passe ne correspondent pas.'); window.history.back();</script>";
        exit;
    }

    // Optionnel : vérification de la force minimale du mot de passe
    if (strlen($password) < 8) {
        echo "<script>alert('❌ Le mot de passe doit contenir au moins 8 caractères.'); window.history.back();</script>";
        exit;
    }

    // Vérifier si l'email existe déjà (prévention doublons)
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$check) {
        echo "<script>alert('❌ Erreur serveur (prepare).'); window.history.back();</script>";
        exit;
    }
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        echo "<script>alert('⚠️ Cet e-mail est déjà utilisé.'); window.history.back();</script>";
        exit;
    }
    $check->close();

    // Hachage du mot de passe
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insertion
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo "<script>alert('❌ Erreur serveur (prepare insert).'); window.history.back();</script>";
        exit;
    }
    $stmt->bind_param("sss", $username, $email, $hashed);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        echo "<script>alert('✅ Compte créé avec succès ! Vous pouvez maintenant vous connecter.'); window.location.href='login.html';</script>";
        exit;
    } else {
        $stmt->close();
        $conn->close();
        echo "<script>alert('❌ Erreur lors de l\'inscription.'); window.history.back();</script>";
        exit;
    }
}
?>
