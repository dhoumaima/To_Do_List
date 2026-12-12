<?php /** Variables : $tasks, $filter, $editTask, $oldTitle, $csrf */ ?>

<?php if ($editTask): ?>
    <form class="task-form" method="post" action="index.php?action=update">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="id" value="<?= (int) $editTask['id'] ?>">
        <label for="title" class="sr-only">Nouveau titre</label>
        <input type="text" id="title" name="title" maxlength="255" required autofocus
               value="<?= htmlspecialchars($editTask['title']) ?>">
        <button type="submit" data-needs-title>Enregistrer</button>
        <a class="button secondary" href="index.php">Annuler</a>
    </form>
<?php else: ?>
    <form class="task-form" method="post" action="index.php?action=add">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <label for="title" class="sr-only">Titre de la tâche</label>
        <input type="text" id="title" name="title" maxlength="255" required
               placeholder="Nouvelle tâche…" value="<?= htmlspecialchars($oldTitle) ?>">
        <button type="submit" data-needs-title>Ajouter</button>
    </form>
<?php endif; ?>

<nav class="filters" aria-label="Filtrer les tâches">
    <?php foreach (['all' => 'Toutes', 'active' => 'En cours', 'done' => 'Terminées'] as $key => $label): ?>
        <a href="index.php?filter=<?= htmlspecialchars($key) ?>"<?= $filter === $key ? ' class="current"' : '' ?>>
            <?= htmlspecialchars($label) ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php if (empty($tasks)): ?>
    <p class="empty">Aucune tâche à afficher.</p>
<?php else: ?>
    <ul class="tasks">
        <?php foreach ($tasks as $task): ?>
            <li class="<?= $task['done'] ? 'done' : '' ?>">
                <span class="title"><?= htmlspecialchars($task['title']) ?></span>
                <div class="actions">
                    <a class="button secondary"
                       href="index.php?action=edit&amp;id=<?= (int) $task['id'] ?>">Modifier</a>

                    <form method="post" action="index.php?action=toggle">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                        <button type="submit"><?= $task['done'] ? 'Rouvrir' : 'Terminer' ?></button>
                    </form>

                    <form method="post" action="index.php?action=delete" class="delete-form">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                        <button type="submit" class="danger">Supprimer</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
