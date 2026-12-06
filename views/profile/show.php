<div class="page container-narrow profile-grid">
    <div class="profile-aside">
        <?php require __DIR__ . '/../partials/_member_card.php'; ?>

        <?php if ($isOwnProfile): ?>
            <a class="button button-outline button-block" href="index.php?action=account">Gérer mon compte</a>
        <?php else: ?>
            <a class="button button-outline button-block" href="index.php?action=messages&with=<?= $member->getId() ?>">Écrire un message</a>
        <?php endif; ?>
    </div>

    <section class="library" aria-labelledby="profile-library-title">
        <h1 id="profile-library-title" class="visually-hidden">Bibliothèque de <?= htmlspecialchars($member->getPseudo()) ?></h1>

        <?php if ($books === []): ?>
            <p class="empty-state">Ce membre n'a pas encore ajouté de livre.</p>
        <?php else: ?>
            <div class="table-scroll">
            <table class="book-table">
                <thead>
                    <tr>
                        <th scope="col">Photo</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td class="book-table-photo">
                                <?php if ($book->getImage() !== null): ?>
                                    <img src="uploads/books/<?= htmlspecialchars($book->getImage()) ?>" alt="">
                                <?php endif; ?>
                            </td>
                            <td><a href="index.php?action=book&id=<?= $book->getId() ?>"><?= htmlspecialchars($book->getTitle()) ?></a></td>
                            <td><?= htmlspecialchars($book->getAuthor()) ?></td>
                            <td class="book-table-description"><?= htmlspecialchars(mb_strimwidth($book->getDescription() ?? '', 0, 90, '…')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </section>
</div>
