<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "config/database.php";
$sql = "SELECT * FROM formations;";
$stmt = $pdo->query($sql);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST['name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $formation_id = $_POST['formation_id'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, last_name, email, password, formation_id)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $name,
        $last_name,
        $email,
        $hashed_password,
        $formation_id
    ]);

    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Espace Membre</title>
</head>

<body>

    <h1>Créer un compte</h1>

    <form action="register.php" method="POST">

        <label>Prénom</label>
        <input type="text" name="name" required>

        <label>Nom</label>
        <input type="text" name="last_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="password" minlength="8" required>

        <label>Formation</label>

        <select name="formation_id" required>
            <option value="">Choisir une formation</option>

            <?php foreach ($formations as $formation): ?>

                <option value="<?= $formation['id'] ?>">
                    <?= htmlspecialchars($formation['name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">S'inscrire</button>

    </form>

    <p>Déjà membre ? <a href="login.php">Se connecter</a></p>

</body>

</html>