<?php /** Gabarit commun. Variables : $content, $flash */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ToDo List</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header>
        <h1><a href="index.php">ToDo List</a></h1>
    </header>

    <main>
        <?php if ($flash): ?>
            <p class="flash flash-<?= htmlspecialchars($flash['type']) ?>" role="alert">
                <?= htmlspecialchars($flash['message']) ?>
            </p>
        <?php endif; ?>

        <?= $content /* HTML déjà échappé par la vue */ ?>
    </main>

    <footer>
        <p>ISSAT Sousse : exercice PHP MVC</p>
    </footer>

    <script src="public/js/app.js"></script>
</body>
</html>
