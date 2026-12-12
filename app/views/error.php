<?php /** Variables : $code, $message */ ?>
<section class="empty">
    <h2>Erreur <?= (int) $code ?></h2>
    <p><?= htmlspecialchars($message) ?></p>
    <p><a href="index.php">Retour à la liste</a></p>
</section>
