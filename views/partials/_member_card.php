<section class="card member-card">
    <?php $avatarPseudo = $member->getPseudo(); $avatarSize = ''; require __DIR__ . '/_avatar.php'; ?>
    <h2 class="member-card-name"><?= htmlspecialchars($member->getPseudo()) ?></h2>
    <p class="member-card-since">Membre depuis le <?= $member->getCreatedAt()->format('d/m/Y') ?></p>
    <p class="label">Bibliothèque</p>
    <p class="member-card-count">
        <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 2h4v12H3zM9 2h4v12H9z"/></svg>
        <?= count($books) ?> livre<?= count($books) > 1 ? 's' : '' ?>
    </p>
</section>
