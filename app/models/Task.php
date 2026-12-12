<?php
/**
 * Modèle : accès à la table tasks. Aucune logique d'affichage.
 */
declare(strict_types=1);

class Task
{
    public function __construct(private PDO $db)
    {
    }

    /** @param string $filter all | active | done */
    public function getAll(string $filter = 'all'): array
    {
        $sql = 'SELECT id, title, done, created_at FROM tasks';
        $params = [];

        if ($filter !== 'all') {
            $sql .= ' WHERE done = ?';
            $params[] = $filter === 'done' ? 1 : 0;
        }

        $stmt = $this->db->prepare($sql . ' ORDER BY created_at DESC, id DESC');
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, title, done, created_at FROM tasks WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function add(string $title): int
    {
        $stmt = $this->db->prepare('INSERT INTO tasks (title) VALUES (?)');
        $stmt->execute([$title]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $title): void
    {
        $stmt = $this->db->prepare('UPDATE tasks SET title = ? WHERE id = ?');
        $stmt->execute([$title, $id]);
    }

    public function toggleDone(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE tasks SET done = 1 - done WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
    }
}
