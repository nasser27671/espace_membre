<?php

session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$error = "";

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM formations";
$stmt = $pdo->query($sql);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $formation_id = $_POST["formation_id"] ?? "";

    if (
        empty($name) || empty($last_name) || empty($email)
        || empty($formation_id)
    ) {

        $error = "Tous les champs sont obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Adresse email invalide.";

    } elseif (!in_array($formation_id, array_column($formations, "id"))) {

        $error = "Formation invalide.";

    } else {

        try {

            $sql = "UPDATE users
                    SET name = ?, last_name = ?, email = ?, formation_id = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $name,
                $last_name,
                $email,
                $formation_id,
                $user_id
            ]);

            $_SESSION["success"] = "Profil mis à jour.";

            header("Location: profile.php");
            exit;

        } catch (PDOException $e) {

            if (($e->errorInfo[1] ?? null) == 1062) {
                $error = "Cet email est déjà utilisé.";
            } else {
                $error = "Une erreur est survenue.";
            }
        }
    }
}

$sql = "SELECT MAX(connected_at) FROM connexion WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$last_connection = $stmt->fetchColumn();

$success = $_SESSION["success"] ?? "";
unset($_SESSION["success"]);

?>

<!DOCTYPE html>
<html lang="fr" class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil | Espace Membre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="w-[92%] max-w-xl mx-auto my-12 bg-white rounded-3xl shadow-2xl border-t-4 border-indigo-600 p-8 sm:p-10 font-sans antialiased">

    <h1 class="text-3xl font-bold tracking-tight text-slate-900 mb-8 pb-6 border-b border-slate-200">
        Mon profil
    </h1>

    <?php if (!empty($success)): ?>

        <p class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6">
            <?= htmlspecialchars($success) ?>
        </p>

    <?php endif; ?>

    <?php if (!empty($error)): ?>

        <p class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>

    <form action="profile.php" method="POST" class="flex flex-col">

        <label for="name" class="text-sm font-semibold text-slate-700 mb-2">
            Prénom
        </label>

        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name ?? $user['name']) ?>" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-5 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

        <label for="last_name" class="text-sm font-semibold text-slate-700 mb-2">
            Nom
        </label>

        <input type="text" id="last_name" name="last_name"
            value="<?= htmlspecialchars($last_name ?? $user['last_name']) ?>" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-5 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

        <label for="email" class="text-sm font-semibold text-slate-700 mb-2">
            Email
        </label>

        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? $user['email']) ?>" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-5 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">

        <label for="formation_id" class="text-sm font-semibold text-slate-700 mb-2">
            Formation
        </label>

        <select id="formation_id" name="formation_id" required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 mb-6 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition cursor-pointer">

            <?php foreach ($formations as $formation): ?>

                <option value="<?= $formation['id'] ?>" <?php
                  if ($formation['id'] == ($formation_id ?? $user['formation_id'])) {
                      echo "selected";
                  }
                  ?>>

                    <?= htmlspecialchars($formation['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-indigo-200 transition">
            Modifier
        </button>

    </form>

    <p class="bg-indigo-50 text-indigo-700 text-sm rounded-xl p-4 mt-6">
        Dernière connexion :
        <?= htmlspecialchars($last_connection ?? "Aucune connexion") ?>
    </p>

    <a href="delete.php"
        class="block text-center mt-8 border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold py-3 rounded-xl transition">
        Supprimer mon compte
    </a>

    <a href="logout.php"
        class="block text-center mt-3 border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold py-3 rounded-xl transition">
        Se déconnecter
    </a>

</body>

</html>