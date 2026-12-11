# TP 3 - Mini-chat PHP

Messagerie instantanée simple, avec pseudonyme, envoi HTTP POST, horodatage, historique limité aux 30 derniers messages et actualisation automatique toutes les 10 secondes.

Les messages sont persistés dans `data/messages.json`, avec verrouillage de fichier pendant l’écriture afin de gérer les envois simultanés.

## Lancer

Copiez `TP3-CHAT` dans `C:\xampp\htdocs\`, démarrez Apache puis ouvrez :

`http://localhost/TP3-CHAT/`
