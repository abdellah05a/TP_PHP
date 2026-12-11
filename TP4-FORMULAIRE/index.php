<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$values = ['nom' => '', 'email' => '', 'telephone' => '', 'mot_de_passe' => '', 'confirmation' => ''];
$errors = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $_) {
        $values[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if ($values['nom'] === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    } elseif (!preg_match('/^[\p{L}][\p{L}\s\-\']{1,49}$/u', $values['nom'])) {
        $errors['nom'] = 'Le nom doit contenir 2 à 50 lettres, espaces, apostrophes ou tirets.';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'L’adresse e-mail est obligatoire.';
    } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Saisissez une adresse e-mail valide.';
    }

    if ($values['telephone'] === '') {
        $errors['telephone'] = 'Le numéro de téléphone est obligatoire.';
    } elseif (!preg_match('/^\+?[0-9][0-9 .\-()]{7,18}$/', $values['telephone'])) {
        $errors['telephone'] = 'Saisissez un numéro de téléphone valide.';
    }

    if ($values['mot_de_passe'] === '') {
        $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
    } elseif (strlen($values['mot_de_passe']) < 8 || !preg_match('/[A-Z]/', $values['mot_de_passe']) || !preg_match('/[a-z]/', $values['mot_de_passe']) || !preg_match('/\d/', $values['mot_de_passe'])) {
        $errors['mot_de_passe'] = 'Au moins 8 caractères, avec une majuscule, une minuscule et un chiffre.';
    }

    if ($values['confirmation'] === '') {
        $errors['confirmation'] = 'Confirmez le mot de passe.';
    } elseif ($values['confirmation'] !== $values['mot_de_passe']) {
        $errors['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
    }

    $submitted = $errors === [];
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 4 - Formulaire sécurisé</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="shell">
    <section class="intro"><p class="eyebrow">TP 4 - VALIDATION PHP</p><h1>Créer votre compte</h1><p>Les informations sont contrôlées côté serveur avant toute validation.</p></section>

    <?php if ($submitted): ?>
        <section class="summary">
            <span class="success-icon">✓</span><p class="eyebrow">INSCRIPTION VALIDÉE</p><h2>Bienvenue, <?= e($values['nom']) ?> !</h2>
            <p>Votre demande a été validée. Voici le récapitulatif sécurisé de vos informations :</p>
            <dl><div><dt>Nom</dt><dd><?= e($values['nom']) ?></dd></div><div><dt>E-mail</dt><dd><?= e($values['email']) ?></dd></div><div><dt>Téléphone</dt><dd><?= e($values['telephone']) ?></dd></div><div><dt>Mot de passe</dt><dd>•••••••• (non affiché)</dd></div></dl>
            <a class="button" href="index.php">Nouvelle inscription</a>
        </section>
    <?php else: ?>
        <form method="post" class="form" novalidate>
            <p class="required">Les champs marqués d’un * sont obligatoires.</p>
            <div class="field full"><label for="nom">Nom complet *</label><input id="nom" name="nom" maxlength="50" value="<?= e($values['nom']) ?>" aria-describedby="nom-error" <?= isset($errors['nom']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['nom'])): ?><small id="nom-error" class="error"><?= e($errors['nom']) ?></small><?php endif; ?></div>
            <div class="field"><label for="email">Adresse e-mail *</label><input id="email" name="email" type="email" maxlength="120" value="<?= e($values['email']) ?>" aria-describedby="email-error" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['email'])): ?><small id="email-error" class="error"><?= e($errors['email']) ?></small><?php endif; ?></div>
            <div class="field"><label for="telephone">Téléphone *</label><input id="telephone" name="telephone" type="tel" maxlength="20" value="<?= e($values['telephone']) ?>" aria-describedby="telephone-error" <?= isset($errors['telephone']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['telephone'])): ?><small id="telephone-error" class="error"><?= e($errors['telephone']) ?></small><?php endif; ?></div>
            <div class="field"><label for="mot_de_passe">Mot de passe *</label><input id="mot_de_passe" name="mot_de_passe" type="password" aria-describedby="mot_de_passe-help mot_de_passe-error" <?= isset($errors['mot_de_passe']) ? 'aria-invalid="true"' : '' ?>><small id="mot_de_passe-help">8 caractères min., majuscule, minuscule et chiffre.</small><?php if (isset($errors['mot_de_passe'])): ?><small id="mot_de_passe-error" class="error"><?= e($errors['mot_de_passe']) ?></small><?php endif; ?></div>
            <div class="field"><label for="confirmation">Confirmer le mot de passe *</label><input id="confirmation" name="confirmation" type="password" aria-describedby="confirmation-error" <?= isset($errors['confirmation']) ? 'aria-invalid="true"' : '' ?>><?php if (isset($errors['confirmation'])): ?><small id="confirmation-error" class="error"><?= e($errors['confirmation']) ?></small><?php endif; ?></div>
            <button class="button full" type="submit">Valider l’inscription</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
