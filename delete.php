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
<html lang="fr" class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer mon compte | Espace Membre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="w-[92%] max-w-md mx-auto my-24 bg-white rounded-3xl shadow-2xl border-t-4 border-red-600 p-8 sm:p-10 font-sans antialiased text-center">

    <h1 class="text-2xl font-bold tracking-tight text-slate-900 mb-5">
        Supprimer mon compte ?
    </h1>

    <p class="bg-red-50 border border-red-200 text-red-700 text-sm leading-relaxed p-5 rounded-xl mb-8">
        Cette action est définitive. Votre compte et votre historique seront supprimés.
    </p>

    <form action="delete.php" method="POST" class="flex flex-col gap-3">

        <button type="submit"
            class="w-full bg-red-600 hover:bg-red-700 active:scale-[0.98] text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-red-100 transition">
            Oui, supprimer
        </button>

        <a href="profile.php"
            class="block w-full border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold py-3.5 rounded-xl transition">
            Annuler
        </a>

    </form>

</body>

</html>