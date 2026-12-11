# TP 05 — Session

Se connecter avec un compte fictif, accéder au profil privé et fermer la session.

Placer le dossier dans `htdocs` (XAMPP) ou `www` (WAMP), démarrer Apache, puis ouvrir `http://localhost/<dossier>/index.php`. Activer les cookies.

Compte fictif — identifiant `etudiant`, mot de passe `Classe2026!`.

Cours, pages PDF 103–113 et 129–139 pour POST, les cookies et le cycle de vie de la session, 250–271 pour la validation et l’échappement.

Compléments natifs — empreinte de démonstration créée avec `password_hash()` et vérifiée avec `password_verify()`. `session_name()`, `session_regenerate_id()` et `session_get_cookie_params()` isolent la session, renouvellent son identifiant et permettent de supprimer son cookie. `random_bytes()` et `bin2hex()` protègent la déconnexion. `header()` et `exit` appliquent les redirections.
