<?php

session_start();
require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];

        $sql = "INSERT INTO connexion (user_id) VALUES (?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user["id"]]);

        header("Location: profile.php");
        exit;

    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr" class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Espace Membre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="w-[92%] max-w-md mx-auto my-24 bg-white rounded-3xl shadow-2xl border-t-4 border-indigo-600 p-8 sm:p-10 font-sans antialiased">

    <h1 class="text-3xl font-bold tracking-tight text-slate-900 mb-8">
        Se connecter
    </h1>

    <p class="text-red-600 text-sm font-medium mb-4 empty:hidden" role="alert"><?= htmlspecialchars($error) ?></p>

    <form method="POST" class="flex flex-col">

        <label for="email" class="text-sm font-semibold text-slate-700 mb-2">
            Email
        </label>

        <input type="email" id="email" name="email"
            placeholder="nom@exemple.com"
            autocomplete="email" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-5 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

        <label for="password" class="text-sm font-semibold text-slate-700 mb-2">
            Mot de passe
        </label>

        <input type="password" id="password" name="password"
            placeholder="Votre mot de passe"
            autocomplete="current-password" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-6 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-indigo-200 transition">
            Se connecter
        </button>

    </form>

    <p class="text-center text-sm text-slate-500 mt-8 pt-6 border-t border-slate-200">
        Pas encore de compte ?
        <a href="register.php"
            class="text-indigo-600 hover:text-indigo-800 font-semibold">
            Créer un compte
        </a>
    </p>

</body>

</html>