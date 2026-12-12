<?php
/**
 * Contrôleur : valide les entrées, appelle le modèle, affiche ou redirige.
 */
declare(strict_types=1);

class TaskController
{
    private const MAX_LENGTH = 255;
    private const FILTERS = ['all', 'active', 'done'];

    public function __construct(private Task $tasks)
    {
    }

    public function index(): void
    {
        $filter = $this->filter($_GET['filter'] ?? 'all');

        self::render('task_list', [
            'tasks'    => $this->tasks->getAll($filter),
            'filter'   => $filter,
            'editTask' => null,
        ]);
    }

    public function add(): void
    {
        $this->checkCsrf();
        [$title, $error] = $this->validateTitle($_POST['title'] ?? '');

        if ($error !== null) {
            $this->flash('error', $error);
            $_SESSION['old_title'] = $title; // conserve la saisie
        } else {
            $this->tasks->add($title);
            $this->flash('success', 'Tâche ajoutée.');
        }

        $this->redirect();
    }

    public function edit(): void
    {
        $task = $this->findOr404($_GET['id'] ?? null);

        self::render('task_list', [
            'tasks'    => $this->tasks->getAll(),
            'filter'   => 'all',
            'editTask' => $task,
        ]);
    }

    public function update(): void
    {
        $this->checkCsrf();
        $task = $this->findOr404($_POST['id'] ?? null);
        [$title, $error] = $this->validateTitle($_POST['title'] ?? '');

        if ($error !== null) {
            $this->flash('error', $error);
            $this->redirect('index.php?action=edit&id=' . (int) $task['id']);
        }

        $this->tasks->update((int) $task['id'], $title);
        $this->flash('success', 'Tâche modifiée.');
        $this->redirect();
    }

    public function toggle(): void
    {
        $this->checkCsrf();
        $task = $this->findOr404($_POST['id'] ?? null);
        $this->tasks->toggleDone((int) $task['id']);
        $this->flash('success', 'État de la tâche mis à jour.');

        // La destination est reconstruite à partir d'un filtre validé.
        $filter = $this->filter($_POST['filter'] ?? 'all');
        $this->redirect($filter === 'all' ? 'index.php' : 'index.php?filter=' . $filter);
    }

    public function delete(): void
    {
        $this->checkCsrf();
        $task = $this->findOr404($_POST['id'] ?? null);
        $this->tasks->delete((int) $task['id']);
        $this->flash('success', 'Tâche supprimée.');

        $filter = $this->filter($_POST['filter'] ?? 'all');
        $this->redirect($filter === 'all' ? 'index.php' : 'index.php?filter=' . $filter);
    }

    /** Affiche une page d'erreur propre (404, 405, 403, 500). */
    public static function error(int $code, string $message): void
    {
        http_response_code($code);
        self::render('error', ['code' => $code, 'message' => $message]);
    }

    /** Insère la vue demandée dans le gabarit commun. */
    private static function render(string $view, array $data): void
    {
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

        // Messages à usage unique.
        $flash = $_SESSION['flash'] ?? null;
        $oldTitle = $_SESSION['old_title'] ?? '';
        unset($_SESSION['flash'], $_SESSION['old_title']);

        $csrf = $_SESSION['csrf'];
        extract($data, EXTR_SKIP);

        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    /** @return array{0: string, 1: ?string} titre nettoyé et message d'erreur */
    private function validateTitle(mixed $input): array
    {
        if (!is_string($input) || !mb_check_encoding($input, 'UTF-8')) {
            return ['', 'Titre invalide.'];
        }

        $title = trim($input);

        if ($title === '') {
            return [$title, 'Le titre est obligatoire.'];
        }
        if (mb_strlen($title, 'UTF-8') > self::MAX_LENGTH) {
            return [$title, 'Le titre ne doit pas dépasser 255 caractères.'];
        }

        return [$title, null];
    }

    private function findOr404(mixed $rawId): array
    {
        $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $task = $id === false ? null : $this->tasks->getById($id);

        if ($task === null) {
            self::error(404, 'Tâche introuvable.');
            exit;
        }

        return $task;
    }

    private function filter(mixed $value): string
    {
        return in_array($value, self::FILTERS, true) ? $value : 'all';
    }

    private function checkCsrf(): void
    {
        $token = $_POST['csrf'] ?? '';

        if (!is_string($token) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            self::error(403, 'Jeton de sécurité invalide. Rechargez la page.');
            exit;
        }
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** Post-Redirect-Get : le code 303 force un GET. */
    private function redirect(string $url = 'index.php'): void
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
