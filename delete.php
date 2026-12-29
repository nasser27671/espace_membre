<?php

session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);

    session_unset();
session_destroy();

header("Location: register.php");
exit;

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer mon compte</title>
</head>
<body>

    <h1>Supprimer mon compte ?</h1>

    <p>Cette action est définitive. Votre compte et votre historique seront supprimés.</p>

    <form action="delete.php" method="POST">
        <button type="submit">Oui, supprimer</button>
        <a href="profile.php">Annuler</a>
    </form>

</body>
</html>