<div class="auth">
    <section class="auth-panel">
        <h1>Connexion</h1>

        <?php if ($errors->has('form')): ?>
            <p class="form-error" role="alert"><?= htmlspecialchars($errors->get('form')) ?></p>
        <?php endif; ?>

        <form class="form" action="index.php?action=login" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <div class="form-field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email"
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                    required maxlength="255" autocomplete="email">
                <?php if ($errors->has('email')): ?>
                    <p class="form-error"><?= htmlspecialchars($errors->get('email')) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password"
                    required autocomplete="current-password">
                <?php if ($errors->has('password')): ?>
                    <p class="form-error"><?= htmlspecialchars($errors->get('password')) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="button button-block">Se connecter</button>
        </form>

        <p>Pas de compte ? <a href="index.php?action=register">Inscrivez-vous</a></p>
    </section>
    <div class="auth-picture" role="presentation"></div>
</div>
