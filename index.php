<?php
session_start();

if (!isset($_SESSION['upload_jeton'])) {
    $_SESSION['upload_jeton'] = bin2hex(random_bytes(32));
}
$jeton = $_SESSION['upload_jeton'];
$dossier = dirname($_SERVER['DOCUMENT_ROOT']) . '/tp06-stockage';
$tailleMax = 2 * 1024 * 1024;
$types = array('png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'pdf' => 'application/pdf');
$erreursEnvoi = array(
    UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale du serveur.',
    UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la limite de 2 Mio.',
    UPLOAD_ERR_PARTIAL => 'Le fichier a été reçu en partie. Recommencez.',
    UPLOAD_ERR_NO_FILE => 'Choisissez un fichier.',
    UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire est indisponible.',
    UPLOAD_ERR_CANT_WRITE => 'Le serveur ne peut pas écrire le fichier temporaire.',
    UPLOAD_ERR_EXTENSION => 'Une extension PHP a interrompu le téléversement.'
);
$erreur = '';
$succes = '';
if (isset($_SESSION['upload_succes'])) {
    $succes = $_SESSION['upload_succes'];
    unset($_SESSION['upload_succes']);
}

function nomValide($nom)
{
    return is_string($nom) && preg_match('/^[a-f0-9]{32}\.(png|jpg|jpeg|pdf)$/D', $nom);
}

$telecharger = filter_input(INPUT_GET, 'telecharger');
if (isset($_GET['telecharger'])) {
    if (!nomValide($telecharger) || !is_file($dossier . '/' . $telecharger)) {
        http_response_code(404);
        exit('Fichier introuvable.');
    }

    $chemin = $dossier . '/' . $telecharger;
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $telecharger . '"');
    header('X-Content-Type-Options: nosniff');
    readfile($chemin);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = filter_input(INPUT_POST, 'action');

    if (count($_POST) === 0 && count($_FILES) === 0) {
        $erreur = 'Envoi vide ou taille maximale du serveur dépassée.';
    } elseif (filter_input(INPUT_POST, 'jeton') !== $jeton) {
        $erreur = 'La demande a expiré. Recommencez.';
    } elseif ($action === 'supprimer') {
        $nom = filter_input(INPUT_POST, 'nom');
        if (!nomValide($nom) || !is_file($dossier . '/' . $nom)) {
            $erreur = 'Fichier introuvable.';
        } elseif (@unlink($dossier . '/' . $nom)) {
            $_SESSION['upload_succes'] = 'Fichier supprimé.';
        } else {
            $erreur = 'La suppression a échoué.';
        }
    } elseif ($action === 'importer') {
        if (!isset($_FILES['fichier']['error']) || !is_int($_FILES['fichier']['error'])) {
            $erreur = 'Choisissez un seul fichier.';
        } else {
            $fichier = $_FILES['fichier'];
            $code = $fichier['error'];

            if ($code !== UPLOAD_ERR_OK) {
                if (isset($erreursEnvoi[$code])) {
                    $erreur = $erreursEnvoi[$code];
                } else {
                    $erreur = 'Erreur de téléversement.';
                }
            } elseif ($fichier['size'] === 0 || $fichier['size'] > $tailleMax) {
                $erreur = 'Choisissez un fichier non vide de 2 Mio au maximum.';
            } else {
                $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

                if (!isset($types[$extension])) {
                    $erreur = 'Extension refusée. Formats autorisés : PNG, JPEG et PDF.';
                } elseif (@mime_content_type($fichier['tmp_name']) !== $types[$extension]) {
                    $erreur = 'Le type réel du fichier ne correspond pas à son extension.';
                } elseif (!is_dir($dossier) && !@mkdir($dossier, 0700) && !is_dir($dossier)) {
                    $erreur = 'Impossible de créer le dossier de stockage.';
                } else {
                    do {
                        $nom = bin2hex(random_bytes(16)) . '.' . $extension;
                        $destination = $dossier . '/' . $nom;
                    } while (is_file($destination));

                    if (@move_uploaded_file($fichier['tmp_name'], $destination)) {
                        $_SESSION['upload_succes'] = 'Fichier importé.';
                    } else {
                        $erreur = 'Impossible d’enregistrer le fichier.';
                    }
                }
            }
        }
    } else {
        $erreur = 'Action invalide.';
    }

    if (isset($_SESSION['upload_succes'])) {
        header('Location: index.php', true, 303);
        exit;
    }
}

$fichiers = array();
if (is_dir($dossier)) {
    $contenu = @scandir($dossier);
    if ($contenu === false) {
        $erreur = 'Impossible de lire le dossier de stockage.';
    } else {
        foreach ($contenu as $nom) {
            if (nomValide($nom) && is_file($dossier . '/' . $nom)) {
                $fichiers[] = $nom;
            }
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des fichiers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Gestion des fichiers</h1>
    <?php if ($succes !== '') { ?><p class="succes" role="status"><?php echo htmlspecialchars($succes); ?></p><?php } ?>
    <?php if ($erreur !== '') { ?><p class="erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p><?php } ?>
    <section>
        <h2>Importer un fichier</h2>
        <p>Formats acceptés : PNG, JPEG et PDF. Taille maximale : 2 Mio.</p>
        <form method="post" action="index.php" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?php echo $jeton; ?>">
            <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo $tailleMax; ?>">
            <label for="fichier">Choisir un fichier</label>
            <input type="file" id="fichier" name="fichier" accept=".png,.jpg,.jpeg,.pdf" required>
            <button name="action" value="importer">Importer</button>
        </form>
    </section>
    <section>
        <h2>Fichiers importés</h2>
        <?php if (count($fichiers) === 0) { ?><p>Aucun fichier importé.</p><?php } else { ?>
            <div class="tableau">
                <table>
                    <thead><tr><th>Nom attribué</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($fichiers as $nom) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($nom); ?></td>
                            <td>
                                <a href="?telecharger=<?php echo htmlspecialchars($nom); ?>">Télécharger</a>
                                <form method="post" action="index.php">
                                    <input type="hidden" name="jeton" value="<?php echo $jeton; ?>">
                                    <input type="hidden" name="nom" value="<?php echo htmlspecialchars($nom); ?>">
                                    <button name="action" value="supprimer">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </section>
</main>
</body>
</html>
