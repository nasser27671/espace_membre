<?php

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
<html lang="fr" class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Espace Membre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="w-[92%] max-w-lg mx-auto my-12 bg-white rounded-3xl shadow-2xl border-t-4 border-indigo-600 p-8 sm:p-10 font-sans antialiased">

    <h1 class="text-3xl font-bold tracking-tight text-slate-900 mb-8">
        Créer un compte
    </h1>

    <form action="register.php" method="POST" class="flex flex-col">

        <label for="name" class="text-sm font-semibold text-slate-700 mb-2">
            Prénom
        </label>

        <input type="text" id="name" name="name"
            placeholder="Votre prénom"
            autocomplete="given-name" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-5 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

        <label for="last_name" class="text-sm font-semibold text-slate-700 mb-2">
            Nom
        </label>

        <input type="text" id="last_name" name="last_name"
            placeholder="Votre nom"
            autocomplete="family-name" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-5 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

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
            placeholder="Créer un mot de passe"
            autocomplete="new-password" minlength="8" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-2 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

        <p class="text-xs text-slate-500 mb-5">
            Minimum 8 caractères.
        </p>

        <label for="formation_id" class="text-sm font-semibold text-slate-700 mb-2">
            Formation
        </label>

        <select id="formation_id" name="formation_id" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-6 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition cursor-pointer">

            <option value="">Choisir une formation</option>

            <?php foreach ($formations as $formation): ?>

                <option value="<?= $formation['id'] ?>">
                    <?= htmlspecialchars($formation['name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-indigo-200 transition">
            S'inscrire
        </button>

    </form>

    <p class="text-center text-sm text-slate-500 mt-8 pt-6 border-t border-slate-200">
        Déjà membre ?
        <a href="login.php"
            class="text-indigo-600 hover:text-indigo-800 font-semibold">
            Se connecter
        </a>
    </p>

</body>

</html>