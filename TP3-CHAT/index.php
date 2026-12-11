<?php
declare(strict_types=1);
session_start();

const MESSAGE_FILE = __DIR__ . '/data/messages.json';
const MAX_MESSAGES = 30;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function getMessages(): array
{
    $content = file_get_contents(MESSAGE_FILE);
    $messages = json_decode($content === false ? '[]' : $content, true);
    return is_array($messages) ? $messages : [];
}

function addMessage(string $author, string $content): void
{
    $handle = fopen(MESSAGE_FILE, 'c+');
    if ($handle === false || !flock($handle, LOCK_EX)) {
        throw new RuntimeException('Impossible d’enregistrer le message.');
    }

    $raw = stream_get_contents($handle);
    $messages = json_decode($raw === false || $raw === '' ? '[]' : $raw, true);
    $messages = is_array($messages) ? $messages : [];
    $messages[] = ['author' => $author, 'content' => $content, 'sent_at' => date('d/m/Y H:i')];
    $messages = array_slice($messages, -MAX_MESSAGES);

    rewind($handle);
    ftruncate($handle, 0);
    fwrite($handle, json_encode($messages, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'nickname') {
        $nickname = trim((string) ($_POST['nickname'] ?? ''));
        if (mb_strlen($nickname) < 2 || mb_strlen($nickname) > 30) {
            $error = 'Le pseudonyme doit contenir entre 2 et 30 caractères.';
        } else {
            $_SESSION['nickname'] = $nickname;
            header('Location: index.php');
            exit;
        }
    }

    if ($action === 'message' && isset($_SESSION['nickname'])) {
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($message === '' || mb_strlen($message) > 500) {
            $error = 'Le message doit contenir entre 1 et 500 caractères.';
        } else {
            addMessage($_SESSION['nickname'], $message);
            header('Location: index.php');
            exit;
        }
    }

    if ($action === 'change_nickname') {
        unset($_SESSION['nickname']);
        header('Location: index.php');
        exit;
    }
}

$nickname = $_SESSION['nickname'] ?? null;
$messages = getMessages();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 3 - Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="app">
    <header><div><p class="eyebrow">TP 3 - MESSAGERIE</p><h1>Le salon</h1></div>
    <?php if ($nickname): ?><form method="post"><input type="hidden" name="action" value="change_nickname"><button class="text-button" type="submit">Changer de pseudo</button></form><?php endif; ?></header>

    <?php if (!$nickname): ?>
        <section class="welcome">
            <h2>Choisissez votre pseudonyme</h2><p>Il sera visible avec chacun de vos messages dans le salon.</p>
            <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
            <form method="post" class="nickname-form"><input type="hidden" name="action" value="nickname"><label for="nickname">Pseudonyme</label><input id="nickname" name="nickname" minlength="2" maxlength="30" required autofocus><button type="submit">Entrer dans le salon</button></form>
        </section>
    <?php else: ?>
        <section class="chat" aria-live="polite">
            <div class="chat-top"><span>Connecté·e en tant que <strong><?= e($nickname) ?></strong></span><button class="refresh" type="button" onclick="window.location.reload()">↻ Actualiser</button></div>
            <div class="messages" id="messages">
                <?php if (!$messages): ?><p class="empty">Aucun message. Lancez la discussion !</p><?php endif; ?>
                <?php foreach ($messages as $item): ?>
                    <article class="message"><div><strong><?= e((string) $item['author']) ?></strong><time><?= e((string) $item['sent_at']) ?></time></div><p><?= nl2br(e((string) $item['content'])) ?></p></article>
                <?php endforeach; ?>
            </div>
            <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
            <form method="post" class="message-form"><input type="hidden" name="action" value="message"><textarea name="message" maxlength="500" required placeholder="Écrivez un message…"></textarea><button type="submit">Envoyer</button></form>
        </section>
    <?php endif; ?>
</main>
<script>
    // Rafraîchit l'historique toutes les 10 secondes, sans interrompre la saisie.
    setInterval(() => { if (!document.activeElement.matches('textarea, input')) window.location.reload(); }, 10000);
</script>
</body>
</html>
