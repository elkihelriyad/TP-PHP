<?php
session_name('TP05SESSION');
session_start();

if (isset($_SESSION['membre'])) {
    header('Location: profil.php');
    exit;
}

$erreur = '';
$identifiant = '';
$hachage = '$2y$12$Qmyl7h.LNM63d0L.UCLcV.kfnkAX3U7SIkA4gEGOoA3GxlhQ1F/Va';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim((string) filter_input(INPUT_POST, 'identifiant'));
    $motDePasse = (string) filter_input(INPUT_POST, 'mot_de_passe');

    if ($identifiant === '' || $motDePasse === '') {
        $erreur = 'Renseignez les deux champs.';
    } elseif ($identifiant !== 'etudiant' || strlen($motDePasse) > 72 || !password_verify($motDePasse, $hachage)) {
        $erreur = 'Identifiant ou mot de passe incorrect.';
    } else {
        session_regenerate_id(true);
        $_SESSION['membre'] = $identifiant;
        $_SESSION['deconnexion_jeton'] = bin2hex(random_bytes(32));
        header('Location: profil.php', true, 303);
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion à l’espace membre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Connexion à l’espace membre</h1>
    <section>
        <?php if ($erreur !== '') { ?><p class="erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p><?php } ?>
        <form method="post" action="index.php">
            <label for="identifiant">Identifiant</label>
            <input id="identifiant" name="identifiant" required autocomplete="username" value="<?php echo htmlspecialchars($identifiant); ?>">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password">
            <button>Se connecter</button>
        </form>
    </section>
</main>
</body>
</html>
