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
    <div>
        <?= $flash_message ?>
    </div>
<?php endif; ?>

<div>
    <form action="/users/register" method="post">
        <div>
            <label for="name">Name : </label>
            <input type="text" name="name" id="name">
        </div>

        <div>
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required>
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
        </div>

        <div>
            <label for="password_confirm">Password confirmation</label>
            <input type="password" name="password_confirm" id="password_confirm">
        </div>

        <button type="submit">S'inscrire</button>
    </form>
</div>

<body>

</body>

</html>