<?php
require_once 'config.php';

$message = null;
$isError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $payload = [
        "email"    => $_POST['email'] ?? '',
        "password" => $_POST['password'] ?? ''
    ];

    $result = call_api('POST', '/auth/login', $payload);

    if ($result['httpCode'] === 200 && isset($result['data']['token'])) {

        $_SESSION['token']     = $result['data']['token'];
        $_SESSION['email']     = $result['data']['email'] ?? '';
        $_SESSION['firstName'] = $result['data']['firstName'] ?? '';
        $_SESSION['lastName']  = $result['data']['lastName'] ?? '';
        $_SESSION['roles']     = $result['data']['roles'] ?? [];

        header('Location: dashboard.php');
        exit;

    } else {
        $isError = true;
        if (is_array($result['data']) && isset($result['data']['message'])) {
            $message = $result['data']['message'];   // ex : "Compte non activé. Veuillez vérifier votre email."
        } else {
            $message = "Erreur : " . json_encode($result['data'], JSON_UNESCAPED_UNICODE);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="app-header">
    <div class="logo">Ecommerce Demo</div>
    <nav>
        <a href="register.php">Inscription</a>
        <a href="login.php">Connexion</a>
    </nav>
</header>

<div class="page-wrapper">
    <div class="card">
        <h2>Connexion</h2>
        <p class="subtitle">Connecte-toi pour accéder à ton tableau de bord.</p>

        <?php if ($message): ?>
            <div class="message <?php echo $isError ? 'error' : ''; ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" placeholder="exemple@mail.com" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Votre mot de passe" required>
            </div>

            <button type="submit" class="button-primary">Se connecter</button>
        </form>

        <div class="bottom-link">
            Pas encore de compte ? <a href="register.php">Créer un compte</a>
        </div>
    </div>
</div>

</body>
</html>
