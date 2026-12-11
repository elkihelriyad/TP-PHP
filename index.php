<?php
session_start();

$nom = '';
$erreur = '';
$succes = '';
$nouvellesValeurs = !isset($_SESSION['captcha_gauche'], $_SESSION['captcha_droite']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = filter_input(INPUT_POST, 'action');
    $nom = trim((string) filter_input(INPUT_POST, 'nom'));
    $nouvellesValeurs = true;

    if ($action === 'envoyer') {
        $reponse = filter_input(INPUT_POST, 'reponse');

        if (!isset($_SESSION['captcha_reponse']) || $reponse !== $_SESSION['captcha_reponse']) {
            $erreur = 'Réponse incorrecte ou défi expiré. Essayez le nouveau calcul.';
        } elseif ($nom === '' || strlen($nom) > 120) {
            $erreur = 'Saisissez votre nom (120 octets au maximum).';
        } else {
            $succes = 'Formulaire validé pour ' . $nom . '.';
            $nom = '';
        }
    }
}

if ($nouvellesValeurs) {
    do {
        $gauche = random_int(1, 9);
        $droite = random_int(1, 9);
        $somme = (string) ($gauche + $droite);
    } while (isset($_SESSION['captcha_reponse']) && $somme === $_SESSION['captcha_reponse']);

    $_SESSION['captcha_gauche'] = $gauche;
    $_SESSION['captcha_droite'] = $droite;
    $_SESSION['captcha_reponse'] = $somme;
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vérification CAPTCHA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Vérification CAPTCHA</h1>
    <?php if ($succes !== '') { ?><p class="succes" role="status"><?php echo htmlspecialchars($succes); ?></p><?php } ?>
    <?php if ($erreur !== '') { ?><p class="erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p><?php } ?>
    <section>
        <form method="post" action="index.php">
            <label for="nom">Nom complet</label>
            <input id="nom" name="nom" maxlength="120" required value="<?php echo htmlspecialchars($nom); ?>">
            <label for="reponse">Combien font <?php echo $_SESSION['captcha_gauche']; ?> + <?php echo $_SESSION['captcha_droite']; ?> ?</label>
            <input id="reponse" name="reponse" inputmode="numeric" maxlength="2" required autocomplete="off">
            <button name="action" value="envoyer">Envoyer</button>
            <button name="action" value="renouveler" formnovalidate>Renouveler le calcul</button>
        </form>
    </section>
</main>
</body>
</html>
