<?php $cardHeadingTag = ($cardHeadingLevel ?? 3) === 2 ? 'h2' : 'h3'; ?>
<article class="book-card">
    <div class="book-card-cover">
        <?php if ($book->getImage() !== null): ?>
            <img src="uploads/books/<?= htmlspecialchars($book->getImage()) ?>" alt="" loading="lazy">
        <?php endif; ?>
        <?php if (!$book->isAvailable()): ?>
            <span class="badge-unavailable">non dispo.</span>
        <?php endif; ?>
    </div>
    <div class="book-card-body">
        <<?= $cardHeadingTag ?> class="book-card-title"><a href="index.php?action=book&id=<?= $book->getId() ?>"><?= htmlspecialchars($book->getTitle()) ?></a></<?= $cardHeadingTag ?>>
        <p class="book-card-author"><?= htmlspecialchars($book->getAuthor()) ?></p>
        <?php if ($book->getOwnerPseudo() !== null): ?>
            <p class="book-card-owner">Vendu par : <?= htmlspecialchars($book->getOwnerPseudo()) ?></p>
        <?php endif; ?>
    </div>
</article>
