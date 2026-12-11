<?php
declare(strict_types=1);
session_start();

function generateCaptcha(): void
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $code = '';
    for ($i = 0; $i < 6; $i++) {
        $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    $_SESSION['captcha_code'] = $code;
}

if (!isset($_SESSION['captcha_code'])) {
    generateCaptcha();
}

$status = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['refresh'])) {
        generateCaptcha();
        header('Location: index.php');
        exit;
    }

    $answer = $_POST['captcha'] ?? '';
    if (is_string($answer) && hash_equals($_SESSION['captcha_code'], $answer)) {
        $status = 'success';
        $message = 'Vérification réussie. Le formulaire peut être traité.';
        generateCaptcha(); // Le code validé ne peut pas être réutilisé.
    } else {
        $status = 'error';
        $message = 'Code incorrect. Un nouveau défi a été généré.';
        generateCaptcha();
    }
}

$captchaCode = $_SESSION['captcha_code'];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 2 - CAPTCHA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
    <p class="eyebrow">TP 2 - PHP SESSIONS</p>
    <h1>Vérification anti-robot</h1>
    <p class="intro">Recopiez exactement le code affiché. La comparaison est sensible aux majuscules et aux minuscules.</p>

    <?php if ($message !== ''): ?>
        <div class="notice <?= $status ?>" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="captcha-box" aria-label="Code CAPTCHA"><?= htmlspecialchars($captchaCode, ENT_QUOTES, 'UTF-8') ?></div>

    <form method="post" class="captcha-form">
        <label for="captcha">Code de sécurité</label>
        <input id="captcha" name="captcha" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" required autofocus>
        <button type="submit">Vérifier le code</button>
    </form>

    <form method="post" class="refresh-form">
        <button type="submit" name="refresh" value="1">↻ Générer un nouveau code</button>
    </form>
    <p class="hint">Chaque erreur ou actualisation crée un nouveau code.</p>
</main>
</body>
</html>
