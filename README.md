# TP 06 — Upload

Importer, lister, télécharger et supprimer des fichiers PNG, JPEG ou PDF de 2 Mio maximum. Le type MIME réel est vérifié et chaque fichier reçoit un nom aléatoire.

1. Placer le dossier dans `htdocs` (XAMPP) ou `www` (WAMP), démarrer Apache et vérifier que PHP dispose de Fileinfo. Régler `upload_max_filesize` à 2M ou plus et `post_max_size` au-dessus de 2M.
2. Ouvrir `http://localhost/<dossier>/index.php`. Au besoin, créer `tp06-stockage` à côté de la racine web et donner à Apache le droit d’y écrire. Garder ce dossier hors de la racine web.

Cours, pages PDF 114–127 pour les fichiers et `$_FILES`, 135–139 pour la session, 163–192 pour le contrôle du nom, 256–271 pour l’échappement.

Compléments natifs — `pathinfo()` et `mime_content_type()` contrôlent le type. `dirname()`, `is_dir()`, `mkdir()`, `scandir()`, `is_file()`, `readfile()` et `unlink()` gèrent le stockage privé. `random_bytes()` et `bin2hex()` fournissent le nom et le jeton. `header()`, `http_response_code()` et `exit` gèrent les réponses et redirections.
