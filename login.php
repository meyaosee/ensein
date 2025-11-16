<?php
session_start();

$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "ecole";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        die("❌ Veuillez remplir tous les champs.");
    }

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["username"] = $username;
            $_SESSION["email"] = $email;

            echo "
            <!DOCTYPE html>
            <html lang='fr'>
            <head>
                <meta charset='UTF-8'>
                <title>Connexion réussie</title>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; padding-top: 100px; }
                    .btn-ok { 
                        background-color: #4CAF50; 
                        color: white; 
                        padding: 10px 20px; 
                        border: none; 
                        border-radius: 5px; 
                        font-size: 16px; 
                        cursor: pointer; 
                    }
                    .btn-ok:hover { background-color: #45a049; }
                </style>
                <script>
                    // Redirection automatique après 5 secondes
                    setTimeout(function() {
                        window.location.href = 'accueil.php';
                    }, 5000);
                </script>
            </head>
            <body>
                <h2>✅ Connexion réussie ! Bienvenue $username</h2>
                <p>Vous allez être redirigé vers la page d'accueil dans quelques secondes.</p>
                <button class='btn-ok' onclick=\"window.location.href='index.html'\">OK</button>
            </body>
            </html>
            ";
            exit;

        } else {
            echo "<script>alert('❌ Mot de passe incorrect !'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('❌ Aucun compte trouvé avec cet email.'); window.history.back();</script>";
    }

    $stmt->close();
}

$conn->close();
?>
