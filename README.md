# ToDo_List (PHP MVC)

## Prérequis
- PHP 8.0 ou plus, extensions `pdo_mysql` et `mbstring`
- MySQL ou MariaDB
- Apache (XAMPP / WAMP / Laragon) ou le serveur intégré `php -S`

## Installation
1. Copier le dossier du projet (dans `htdocs` / `www` pour Apache).
2. Importer la base : phpMyAdmin > Importer > `database/todolist.sql`,
   ou `mysql -u root -p < database/todolist.sql`.
   Importer une seule fois : un second import ajoute à nouveau les données de test.
3. Vérifier les paramètres dans `config/database.php`.
4. Lancer `php -S localhost:8000` depuis le dossier du projet puis ouvrir
   http://localhost:8000 (ou http://localhost/Dhaou_Oumaima_ToDoList avec Apache).

`php -S` ignore `.htaccess` : le réserver au développement local.

## Paramètres de la base
| Constante | Défaut | Variable d'environnement |
|---|---|---|
| HOST | 127.0.0.1 | DB_HOST |
| NAME | todolist | DB_NAME |
| USER | root | DB_USER |
| PASS | (vide) | DB_PASS |

## Fonctionnalités réalisées
- Ajouter, lister, modifier, terminer / rouvrir, supprimer une tâche
- Architecture MVC, front controller, routage par liste blanche (404 / 405)
- PDO avec requêtes préparées, échappement `htmlspecialchars`
- Validation serveur du titre, Post-Redirect-Get
- Interface responsive, confirmation de suppression, bouton désactivé si vide
- Bonus : messages flash, protection CSRF, filtres

## Bonus non réalisés
AJAX et URL propres.
