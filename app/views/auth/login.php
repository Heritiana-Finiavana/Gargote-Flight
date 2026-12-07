<?php
$flash_message = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification</title>
</head>
<?php if (!empty($flash_message)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash_message['type']) ?>">
        <?= htmlspecialchars($flash_message['message']) ?>
    </div>
<?php endif; ?>

<div>
    <form action="/auth/login" method="post">
        <div>
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required>
        </div>

        <div>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" required>
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>

<body>

</body>

</html>