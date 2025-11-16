<?php
// ==========================
// Connexion à la base de données
// ==========================
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'ecole'; // change selon ta base

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("❌ Échec de la connexion à la base : " . $conn->connect_error);
}

// ==========================
// Traitement du formulaire
// ==========================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ✅ Sécurisation des champs
    $nom       = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $email     = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $telephone = htmlspecialchars(trim($_POST['telephone'] ?? ''));
    $sujet     = htmlspecialchars(trim($_POST['sujet'] ?? ''));
    $message   = htmlspecialchars(trim($_POST['message'] ?? ''));

    // ✅ Vérification des champs obligatoires
    if (!$nom || !$email || !$sujet || !$message) {
        echo "<h3 style='color:red;text-align:center;margin-top:30px;'>⚠️ Veuillez remplir tous les champs obligatoires.</h3>";
        echo "<div style='text-align:center;margin-top:20px;'>
                <button onclick=\"window.location.href='index.html';\">OK</button>
              </div>";
        exit;
    }

    // ✅ Insertion en base
    $stmt = $conn->prepare("INSERT INTO contact (nom, email, telephone, sujet, message, date_envoi) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssss", $nom, $email, $telephone, $sujet, $message);

    if ($stmt->execute()) {
        echo "<h3 style='color:green;text-align:center;margin-top:30px;'>✅ Merci $nom, votre message a été envoyé avec succès !</h3>";
    } else {
        echo "<h3 style='color:red;text-align:center;margin-top:30px;'>❌ Une erreur est survenue lors de l'envoi du message.</h3>";
    }

    // 🔹 Bouton OK pour revenir à l'accueil
    echo "<div style='text-align:center;margin-top:20px;'>
            <button onclick=\"window.location.href='index.html';\">OK</button>
          </div>";

    $stmt->close();
    $conn->close();

} else {
    echo "<h3 style='color:red;text-align:center;margin-top:30px;'>Méthode non autorisée.</h3>";
    echo "<div style='text-align:center;margin-top:20px;'>
            <button onclick=\"window.location.href='index.html';\">OK</button>
          </div>";
}
?>
