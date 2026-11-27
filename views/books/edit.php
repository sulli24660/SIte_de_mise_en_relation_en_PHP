<div class="page container-narrow">
    <a class="back-link" href="index.php?action=account">← retour</a>
    <h1>Modifier les informations</h1>

    <?php
    $formAction = 'index.php?action=book-edit&id=' . $book->getId();
    require __DIR__ . '/_form.php';
    ?>
</div>
