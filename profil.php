<?php
session_name('TP05SESSION');
session_start();

if (!isset($_SESSION['membre'])) {
    header('Location: index.php');
    exit;
}

header('Cache-Control: no-store');
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (filter_input(INPUT_POST, 'jeton') === $_SESSION['deconnexion_jeton']) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
        session_unset();
        session_destroy();
        header('Location: index.php', true, 303);
        exit;
    }
    $erreur = 'La demande de déconnexion a expiré.';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil privé</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Profil privé</h1>
    <section>
        <?php if ($erreur !== '') { ?><p class="erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p><?php } ?>
        <h2>Bienvenue, <?php echo htmlspecialchars($_SESSION['membre']); ?></h2>
        <p>Compte de démonstration étudiant.</p>
        <form method="post" action="profil.php">
            <input type="hidden" name="jeton" value="<?php echo $_SESSION['deconnexion_jeton']; ?>">
            <button>Se déconnecter</button>
        </form>
    </section>
</main>
</body>
</html>
