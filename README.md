# TP 03 — Chat

Publier des messages sous un pseudonyme et consulter les 20 derniers dans l’ordre chronologique. Le lien d’actualisation recharge le salon.

1. Placer le dossier dans `htdocs` (XAMPP) ou `www` (WAMP). Démarrer Apache et MySQL.
2. Importer `database.sql` avec phpMyAdmin et adapter `connexion.php` au besoin. Activer PDO MySQL.
3. Ouvrir `http://localhost/<dossier>/index.php`.

Cours, pages PDF 73–75 pour les boucles, 103–109 et 250–271 pour POST, la session et l’échappement, 302–325 pour PDO et l’insertion horodatée, 330–350 pour le tri et la limite.

Compléments natifs — `random_bytes()` et `bin2hex()` protègent l’envoi. `header()` et `exit` empêchent la répétition du POST lors d’une actualisation.
