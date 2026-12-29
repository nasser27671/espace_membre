<?php

session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM formations";
$stmt = $pdo->query($sql);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC); 

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon profil</title>
</head>

<body>

    <h1>Mon profil</h1>

    <form action="profile.php" method="POST">

        <label>Prénom</label>
        <input type="text" name="name"
            value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>Nom</label>
        <input type="text" name="last_name"
            value="<?= htmlspecialchars($user['last_name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email"
            value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Formation</label>

        <select name="formation_id" required>

            <?php foreach ($formations as $formation): ?>

                <option value="<?= $formation['id'] ?>"
                    <?php
                    if ($formation['id'] == $user['formation_id']) {
                        echo "selected";
                    }
                    ?>>
                    <?= htmlspecialchars($formation['name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Modifier</button>

    </form>

    <a href="supprimer.php">Supprimer mon compte</a>
    <a href="logout.php">Se déconnecter</a>

</body>

</html>