<nav class="breadcrumb container" aria-label="Fil d'Ariane">
    <a href="index.php?action=books">Nos livres</a> &gt; <?= htmlspecialchars($book->getTitle()) ?>
</nav>

<article class="book-detail">
    <div class="book-detail-cover">
        <?php if ($book->getImage() !== null): ?>
            <img src="uploads/books/<?= htmlspecialchars($book->getImage()) ?>" alt="Couverture de « <?= htmlspecialchars($book->getTitle()) ?> »">
        <?php endif; ?>
    </div>

    <div class="book-detail-info">
        <h1><?= htmlspecialchars($book->getTitle()) ?></h1>
        <p class="book-detail-author">par <?= htmlspecialchars($book->getAuthor()) ?></p>
        <span class="<?= $book->isAvailable() ? 'badge-available' : 'badge-unavailable' ?>"><?= $book->isAvailable() ? 'disponible' : 'non dispo.' ?></span>

        <h2 class="label">Description</h2>
        <p class="book-detail-description"><?= nl2br(htmlspecialchars($book->getDescription() ?? '')) ?></p>

        <?php if ($owner !== null): ?>
            <h2 class="label">Propriétaire</h2>
            <a class="member-chip" href="index.php?action=profile&id=<?= $owner->getId() ?>">
                <span class="avatar avatar-small" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($owner->getPseudo(), 0, 1))) ?></span>
                <?= htmlspecialchars($owner->getPseudo()) ?>
            </a>

            <?php if (!$isOwnBook): ?>
                <a class="button button-block" href="index.php?action=messages&with=<?= $owner->getId() ?>">Envoyer un message</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</article>
