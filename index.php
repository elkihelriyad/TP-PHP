<?php
session_start();
require 'connexion.php';

if (!isset($_SESSION['chat_jeton'])) {
    $_SESSION['chat_jeton'] = bin2hex(random_bytes(32));
}
$jeton = $_SESSION['chat_jeton'];

$pseudo = '';
if (isset($_SESSION['chat_pseudo'])) {
    $pseudo = $_SESSION['chat_pseudo'];
}
$message = '';
$erreur = '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pseudo = trim((string) filter_input(INPUT_POST, 'pseudo'));
        $message = trim((string) filter_input(INPUT_POST, 'message'));

        if (filter_input(INPUT_POST, 'jeton') !== $jeton) {
            $erreur = 'La demande a expiré. Recommencez.';
        } elseif ($pseudo === '' || strlen($pseudo) > 60) {
            $erreur = 'Saisissez un pseudonyme de 60 octets au maximum.';
        } elseif ($message === '' || strlen($message) > 500) {
            $erreur = 'Saisissez un message de 500 octets au maximum.';
        } else {
            $requete = $pdo->prepare('INSERT INTO messages (pseudo, message) VALUES (:pseudo, :message)');
            $requete->bindParam(':pseudo', $pseudo);
            $requete->bindParam(':message', $message);
            $requete->execute();
            $_SESSION['chat_pseudo'] = $pseudo;
            header('Location: index.php', true, 303);
            exit;
        }
    }

    $requete = $pdo->prepare('SELECT pseudo, message, date_envoi FROM messages ORDER BY date_envoi DESC, id DESC LIMIT 20');
    $requete->execute();
    $messages = $requete->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    $erreur = 'Le salon est indisponible. Vérifiez la base de données.';
    $messages = array();
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salon de discussion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Salon de discussion</h1>
    <?php if ($erreur !== '') { ?><p class="erreur" role="alert"><?php echo htmlspecialchars($erreur); ?></p><?php } ?>
    <section>
        <h2>Derniers messages</h2>
        <p><a href="index.php">Actualiser la conversation</a></p>
        <?php if (count($messages) === 0) { ?><p>Aucun message pour le moment.</p><?php } ?>
        <?php for ($i = count($messages) - 1; $i >= 0; $i--) { ?>
            <article>
                <strong><?php echo htmlspecialchars($messages[$i]['pseudo']); ?></strong>
                <time><?php echo htmlspecialchars($messages[$i]['date_envoi']); ?></time>
                <p><?php echo htmlspecialchars($messages[$i]['message']); ?></p>
            </article>
        <?php } ?>
    </section>
    <section>
        <h2>Envoyer un message</h2>
        <form method="post" action="index.php">
            <input type="hidden" name="jeton" value="<?php echo $jeton; ?>">
            <label for="pseudo">Pseudonyme</label>
            <input id="pseudo" name="pseudo" maxlength="60" required value="<?php echo htmlspecialchars($pseudo); ?>">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" maxlength="500" required><?php echo htmlspecialchars($message); ?></textarea>
            <button>Envoyer</button>
        </form>
    </section>
</main>
</body>
</html>
