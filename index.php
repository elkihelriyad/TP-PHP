<?php
$nom = '';
$courriel = '';
$erreurNom = '';
$erreurCourriel = '';
$erreurMotDePasse = '';
$valide = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) filter_input(INPUT_POST, 'nom'));
    $courriel = trim((string) filter_input(INPUT_POST, 'courriel'));
    $motDePasse = (string) filter_input(INPUT_POST, 'mot_de_passe');

    if ($nom === '') {
        $erreurNom = 'Saisissez votre nom.';
    } elseif (strlen($nom) > 120 || !preg_match("/^[\p{L}][\p{L}\p{M} '’-]*$/uD", $nom)) {
        $erreurNom = 'Utilisez des lettres, espaces, apostrophes ou traits d’union.';
    }

    if ($courriel === '') {
        $erreurCourriel = 'Saisissez votre adresse e-mail.';
    } elseif (strlen($courriel) > 254 || !filter_var($courriel, FILTER_VALIDATE_EMAIL)) {
        $erreurCourriel = 'Saisissez une adresse e-mail valide.';
    }

    if ($motDePasse === '') {
        $erreurMotDePasse = 'Saisissez un mot de passe.';
    } elseif (!preg_match('/^(?=\S{8,}$)(?=\S*[A-Z])(?=\S*\d)(?=\S*\W)\S+$/D', $motDePasse)) {
        $erreurMotDePasse = 'Utilisez au moins 8 caractères, avec une majuscule, un chiffre et un caractère spécial, sans espace.';
    }

    $valide = $erreurNom === '' && $erreurCourriel === '' && $erreurMotDePasse === '';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire d’inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Formulaire d’inscription</h1>
    <?php if ($valide) { ?>
        <section>
            <h2>Récapitulatif</h2>
            <p class="succes" role="status">Formulaire validé.</p>
            <dl>
                <dt>Nom complet</dt><dd><?php echo htmlspecialchars($nom); ?></dd>
                <dt>Adresse e-mail</dt><dd><?php echo htmlspecialchars($courriel); ?></dd>
            </dl>
            <a href="index.php">Revenir au formulaire</a>
        </section>
    <?php } else { ?>
        <section>
            <form method="post" action="index.php" novalidate>
                <label for="nom">Nom complet</label>
                <input id="nom" name="nom" maxlength="120" required value="<?php echo htmlspecialchars($nom); ?>" aria-describedby="erreur-nom">
                <div id="erreur-nom"><?php if ($erreurNom !== '') { ?><p class="erreur"><?php echo htmlspecialchars($erreurNom); ?></p><?php } ?></div>
                <label for="courriel">Adresse e-mail</label>
                <input type="email" id="courriel" name="courriel" maxlength="254" required value="<?php echo htmlspecialchars($courriel); ?>" aria-describedby="erreur-courriel">
                <div id="erreur-courriel"><?php if ($erreurCourriel !== '') { ?><p class="erreur"><?php echo htmlspecialchars($erreurCourriel); ?></p><?php } ?></div>
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="new-password" aria-describedby="aide-mot-de-passe">
                <div id="aide-mot-de-passe">
                    <?php if ($erreurMotDePasse !== '') { ?><p class="erreur"><?php echo htmlspecialchars($erreurMotDePasse); ?></p><?php } else { ?>
                        <p>Au moins 8 caractères, avec une majuscule, un chiffre et un caractère spécial, sans espace.</p>
                    <?php } ?>
                </div>
                <button>Valider</button>
            </form>
        </section>
    <?php } ?>
</main>
</body>
</html>
