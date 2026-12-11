<?php
session_start();
require 'connexion.php';

if (!isset($_SESSION['crud_jeton'])) {
    $_SESSION['crud_jeton'] = bin2hex(random_bytes(32));
}

$jeton = $_SESSION['crud_jeton'];
$erreur = '';
$succes = '';
$nom = '';
$courriel = '';
$mode = filter_input(INPUT_GET, 'mode');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$modification = false;
$confirmation = false;

if (isset($_SESSION['crud_succes'])) {
    $succes = $_SESSION['crud_succes'];
    unset($_SESSION['crud_succes']);
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = filter_input(INPUT_POST, 'action');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (filter_input(INPUT_POST, 'jeton') !== $jeton) {
            $erreur = 'La demande a expiré. Recommencez.';
        } elseif ($action === 'supprimer' && $id > 0) {
            $requete = $pdo->prepare('DELETE FROM etudiants WHERE id = :id');
            $requete->bindParam(':id', $id, PDO::PARAM_INT);
            $requete->execute();
            $_SESSION['crud_succes'] = 'Étudiant supprimé.';
        } elseif ($action === 'ajouter' || ($action === 'modifier' && $id > 0)) {
            $modification = $action === 'modifier';
            $nom = trim((string) filter_input(INPUT_POST, 'nom'));
            $courriel = trim((string) filter_input(INPUT_POST, 'courriel'));

            if ($nom === '' || strlen($nom) > 120) {
                $erreur = 'Saisissez un nom de 120 octets au maximum.';
            } elseif (strlen($courriel) > 254 || !filter_var($courriel, FILTER_VALIDATE_EMAIL)) {
                $erreur = 'Saisissez une adresse e-mail valide.';
            } else {
                if ($modification) {
                    $requete = $pdo->prepare('UPDATE etudiants SET nom = :nom, courriel = :courriel WHERE id = :id');
                    $requete->bindParam(':id', $id, PDO::PARAM_INT);
                } else {
                    $requete = $pdo->prepare('INSERT INTO etudiants (nom, courriel) VALUES (:nom, :courriel)');
                }
                $requete->bindParam(':nom', $nom);
                $requete->bindParam(':courriel', $courriel);
                $requete->execute();
                if ($modification) {
                    $_SESSION['crud_succes'] = 'Étudiant modifié.';
                } else {
                    $_SESSION['crud_succes'] = 'Étudiant ajouté.';
                }
            }
        } else {
            $erreur = 'Action invalide.';
        }

        if (isset($_SESSION['crud_succes'])) {
            header('Location: index.php', true, 303);
            exit;
        }
    } elseif ($mode === 'modifier' || $mode === 'confirmer') {
        $requete = $pdo->prepare('SELECT id, nom, courriel FROM etudiants WHERE id = :id');
        $requete->bindParam(':id', $id, PDO::PARAM_INT);
        $requete->execute();
        $resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
        if (count($resultat) === 0) {
            $erreur = 'Étudiant introuvable.';
        } else {
            $nom = $resultat[0]['nom'];
            $courriel = $resultat[0]['courriel'];
            $modification = $mode === 'modifier';
            $confirmation = $mode === 'confirmer';
        }
    }

    $requete = $pdo->prepare('SELECT id, nom, courriel FROM etudiants ORDER BY nom ASC, id ASC');
    $requete->execute();
    $etudiants = $requete->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    $erreur = 'La base de données ne répond pas. Vérifiez sa configuration.';
    $etudiants = array();
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Gestion des étudiants</h1>
    <?php if ($succes !== '') { ?><p class="succes" role="status"><?php echo htmlspecialchars($succes); ?></p><?php } ?>
    <?php if ($erreur !== '') { ?><p class="erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p><?php } ?>
    <?php if ($confirmation) { ?>
        <section>
            <h2>Confirmer la suppression</h2>
            <p>Voulez-vous supprimer <?php echo htmlspecialchars($nom); ?> ?</p>
            <form method="post" action="index.php">
                <input type="hidden" name="jeton" value="<?php echo $jeton; ?>">
                <input type="hidden" name="id" value="<?php echo (int) $id; ?>">
                <button name="action" value="supprimer">Confirmer</button>
                <a href="index.php">Annuler</a>
            </form>
        </section>
    <?php } else { ?>
        <section>
            <h2><?php if ($modification) { echo 'Modifier un étudiant'; } else { echo 'Ajouter un étudiant'; } ?></h2>
            <form method="post" action="index.php">
                <input type="hidden" name="jeton" value="<?php echo $jeton; ?>">
                <?php if ($modification) { ?><input type="hidden" name="id" value="<?php echo (int) $id; ?>"><?php } ?>
                <label for="nom">Nom complet</label>
                <input id="nom" name="nom" maxlength="120" required value="<?php echo htmlspecialchars($nom); ?>">
                <label for="courriel">Adresse e-mail</label>
                <input type="email" id="courriel" name="courriel" maxlength="254" required value="<?php echo htmlspecialchars($courriel); ?>">
                <?php if ($modification) { ?>
                    <button name="action" value="modifier">Enregistrer</button>
                    <a href="index.php">Annuler</a>
                <?php } else { ?>
                    <button name="action" value="ajouter">Ajouter</button>
                <?php } ?>
            </form>
        </section>
    <?php } ?>
    <section>
        <h2>Étudiants par ordre alphabétique</h2>
        <?php if (count($etudiants) === 0) { ?><p>Aucun étudiant à afficher.</p><?php } else { ?>
            <div class="tableau">
                <table>
                    <thead><tr><th>Nom</th><th>Adresse e-mail</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($etudiants as $etudiant) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($etudiant['nom']); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['courriel']); ?></td>
                            <td>
                                <a href="?mode=modifier&amp;id=<?php echo (int) $etudiant['id']; ?>">Modifier</a>
                                <a href="?mode=confirmer&amp;id=<?php echo (int) $etudiant['id']; ?>">Supprimer</a>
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
