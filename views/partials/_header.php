<?php
$currentPage = static fn (string ...$actions): string => in_array($currentAction, $actions, true) ? ' aria-current="page"' : '';
?>
<header class="site-header">
    <nav class="site-nav container" aria-label="Navigation principale">
        <a class="logo" href="index.php?action=home">
            <img src="img/logo.png" alt="Tom Troc, accueil" width="155" height="51">
        </a>

        <div class="nav-main">
            <a href="index.php?action=home"<?= $currentPage('home') ?>>Accueil</a>
            <a href="index.php?action=books"<?= $currentPage('books', 'book') ?>>Nos livres à l'échange</a>
        </div>

        <div class="nav-user">
            <?php if ($isLoggedIn): ?>
                <a href="index.php?action=messages"<?= $currentPage('messages') ?>>
                    <img src="img/icon-messages.png" alt="" width="15" height="14">
                    Messagerie
                    <?php if ($unreadMessagesCount > 0): ?>
                        <span class="badge-count" aria-label="<?= $unreadMessagesCount ?> message(s) non lu(s)"><?= $unreadMessagesCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="index.php?action=account"<?= $currentPage('account', 'book-create', 'book-edit') ?>>
                    <img src="img/icon-account.png" alt="" width="10" height="13">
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
