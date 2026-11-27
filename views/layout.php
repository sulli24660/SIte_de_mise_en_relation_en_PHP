<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tom Troc · Échange de livres entre particuliers</title>
    <meta name="description" content="Tom Troc, la plateforme d'échange de livres entre lecteurs passionnés.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,600;1,300&family=Playfair+Display&display=swap">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <?php require __DIR__ . '/partials/_header.php'; ?>
    <main class="site-main">
        <?php if ($success !== null): ?>
            <p class="flash-success" role="status"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>
        <?php require $templatePath ?>
    </main>
    <?php require __DIR__ . '/partials/_footer.php'; ?>
</body>

</html>
