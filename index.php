<?php
/**
 * Front controller : point d'entrée unique de l'application.
 */
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/Task.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

// Liste blanche : action => méthode HTTP autorisée.
// Le nom de l'action est aussi celui de la méthode du contrôleur.
$routes = [
    'index'  => 'GET',
    'add'    => 'POST',
    'edit'   => 'GET',
    'update' => 'POST',
    'toggle' => 'POST',
    'delete' => 'POST',
];

$action = $_GET['action'] ?? 'index';

if (!is_string($action) || !array_key_exists($action, $routes)) {
    TaskController::error(404, 'Page introuvable.');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== $routes[$action]) {
    header('Allow: ' . $routes[$action]);
    TaskController::error(405, 'Méthode non autorisée.');
    exit;
}

try {
    $controller = new TaskController(new Task(Database::getConnection()));
    $controller->$action(); // sûr : $action vient de la liste blanche
} catch (PDOException $e) {
    // Le détail va dans le journal du serveur, jamais à l'écran.
    error_log($e->getMessage());
    TaskController::error(500, 'Erreur de base de données. Vérifiez la configuration.');
}
