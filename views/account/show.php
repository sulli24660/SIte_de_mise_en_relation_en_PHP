<div class="page container-narrow">
    <h1>Mon compte</h1>

    <div class="account-grid">
        <?php $member = $user; require __DIR__ . '/../partials/_member_card.php'; ?>

        <section class="card account-settings">
            <h2 class="card-title">Vos informations personnelles</h2>

            <?php if ($errors->has('form')): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($errors->get('form')) ?></p>
            <?php endif; ?>

            <form class="form form-soft" action="index.php?action=account" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-field">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email"
                        value="<?= htmlspecialchars($old['email'] ?? $user->getEmail()) ?>"
                        required maxlength="255" autocomplete="email">
                    <?php if ($errors->has('email')): ?>
                        <p class="form-error"><?= htmlspecialchars($errors->get('email')) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password"
                        minlength="8" autocomplete="new-password" aria-describedby="password-help">
                    <p id="password-help" class="form-help">Laissez vide pour conserver votre mot de passe actuel.</p>
                    <?php if ($errors->has('password')): ?>
                        <p class="form-error"><?= htmlspecialchars($errors->get('password')) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="pseudo">Pseudo</label>
                    <input type="text" id="pseudo" name="pseudo"
                        value="<?= htmlspecialchars($old['pseudo'] ?? $user->getPseudo()) ?>"
                        required minlength="3" maxlength="50" autocomplete="username">
                    <?php if ($errors->has('pseudo')): ?>
                        <p class="form-error"><?= htmlspecialchars($errors->get('pseudo')) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="button button-outline button-small">Enregistrer</button>
            </form>
        </section>
    </div>

    <section class="library">
        <div class="library-head">
            <h2 class="card-title">Ma bibliothèque</h2>
            <a class="button button-small" href="index.php?action=book-create">Ajouter un livre</a>
        </div>

        <?php if ($books === []): ?>
            <p class="empty-state">Vous n'avez encore ajouté aucun livre.</p>
        <?php else: ?>
            <div class="table-scroll">
            <table class="book-table">
                <thead>
                    <tr>
                        <th scope="col">Photo</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Description</th>
                        <th scope="col">Disponibilité</th>
                        <th scope="col">Action</th>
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
                            <td><?= htmlspecialchars($book->getTitle()) ?></td>
                            <td><?= htmlspecialchars($book->getAuthor()) ?></td>
                            <td class="book-table-description"><?= htmlspecialchars(mb_strimwidth($book->getDescription() ?? '', 0, 90, '…')) ?></td>
                            <td>
                                <span class="<?= $book->isAvailable() ? 'badge-available' : 'badge-unavailable' ?>"><?= $book->isAvailable() ? 'disponible' : 'non dispo.' ?></span>
                            </td>
                            <td class="book-table-actions">
                                <a href="index.php?action=book-edit&id=<?= $book->getId() ?>">Éditer</a>
                                <form action="index.php?action=book-delete&id=<?= $book->getId() ?>" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <button type="submit" class="link-button link-danger" aria-label="Supprimer « <?= htmlspecialchars($book->getTitle()) ?> »">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </section>
</div>
