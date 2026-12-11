# TP 2 - CAPTCHA PHP

Système de CAPTCHA alphanumérique à six caractères pour protéger un formulaire contre les soumissions automatisées.

## Fonctionnalités

- Code aléatoire stocké dans `$_SESSION`.
- Vérification stricte, sensible à la casse, avec `hash_equals`.
- Bouton de régénération du défi.
- Nouveau code après chaque échec et après une validation réussie.

## Lancer le projet

Copiez le dossier `TP2-CAPTCHA` dans `C:\xampp\htdocs\`, démarrez Apache dans XAMPP, puis ouvrez :

`http://localhost/TP2-CAPTCHA/`
