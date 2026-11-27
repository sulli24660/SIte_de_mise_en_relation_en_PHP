<?php
$currentPage = static fn (string ...$actions): string => in_array($currentAction, $actions, true) ? ' aria-current="page"' : '';
?>
<header class="site-header">
    <nav class="site-nav container" aria-label="Navigation principale">
        <a class="logo" href="index.php?action=home">
            <span class="logo-mark" aria-hidden="true">TT</span>
            <span class="logo-text">Tom Troc</span>
        </a>

        <div class="nav-main">
            <a href="index.php?action=home"<?= $currentPage('home') ?>>Accueil</a>
            <a href="index.php?action=books"<?= $currentPage('books', 'book') ?>>Nos livres à l'échange</a>
        </div>

        <div class="nav-user">
            <?php if ($isLoggedIn): ?>
                <a href="index.php?action=messages"<?= $currentPage('messages') ?>>
                    <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2C4.1 2 1 4.5 1 7.6c0 1.6.9 3.1 2.3 4.1L2.8 14l2.9-1.4c.7.2 1.5.3 2.3.3 3.9 0 7-2.5 7-5.6S11.9 2 8 2Z"/></svg>
                    Messagerie
                    <?php if ($unreadMessagesCount > 0): ?>
                        <span class="badge-count" aria-label="<?= $unreadMessagesCount ?> message(s) non lu(s)"><?= $unreadMessagesCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="index.php?action=account"<?= $currentPage('account', 'book-create', 'book-edit') ?>>
                    <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="5" r="3"/><path d="M2 15c0-3.3 2.7-5 6-5s6 1.7 6 5"/></svg>
                    Mon compte
                </a>
                <form action="index.php?action=logout" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <button type="submit" class="link-button">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="index.php?action=login"<?= $currentPage('login', 'register') ?>>Connexion</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
