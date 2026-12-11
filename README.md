# TP 06 — Upload

Importer, lister, télécharger et supprimer des fichiers PNG, JPEG ou PDF de 2 Mio maximum. Le type MIME réel est vérifié et chaque fichier reçoit un nom aléatoire.

1. Placer le dossier dans `htdocs` (XAMPP) ou `www` (WAMP), démarrer Apache et vérifier que PHP dispose de Fileinfo. Régler `upload_max_filesize` à 2M ou plus et `post_max_size` au-dessus de 2M.
2. Ouvrir `http://localhost/<dossier>/index.php`. Au besoin, créer `tp06-stockage` à côté de la racine web et donner à Apache le droit d’y écrire. Garder ce dossier hors de la racine web.
