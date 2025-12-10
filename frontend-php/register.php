<?php
require_once 'config.php';

$message  = null;
$isError  = false;
$redirectToOtp = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $payload = [
        "firstName" => $_POST['firstName'] ?? '',
        "lastName"  => $_POST['lastName'] ?? '',
        "email"     => $_POST['email'] ?? '',
        "password"  => $_POST['password'] ?? '',
        "role"      => $_POST['role'] ?? 'CLIENT'
    ];

    $result = call_api('POST', '/auth/register', $payload);

    if ($result['httpCode'] >= 200 && $result['httpCode'] < 300) {

        // Réponse succès (String dans ton API)
        if (is_array($result['data']) && isset($result['data']['message'])) {
            $message = $result['data']['message'];
        } else {
            $message = is_string($result['data']) ? $result['data'] : "Inscription réussie.";
        }

        $isError = false;

        // Si c'est un CLIENT → on redirige vers la page OTP
        if ($payload['role'] === 'CLIENT') {
            $_SESSION['pending_email'] = $payload['email'];
            $redirectToOtp = true;
        }

    } else {
        $isError = true;

        if (is_array($result['data']) && isset($result['data']['message'])) {
            $message = $result['data']['message'];               // ex : "Cet email est déjà utilisé"
        } else {
            $message = "Erreur : " . json_encode($result['data'], JSON_UNESCAPED_UNICODE);
        }
    }
}

// Redirection après traitement, AVANT le HTML
if ($redirectToOtp) {
    header('Location: verify_otp.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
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
        <h2>Créer un compte</h2>
        <p class="subtitle">Inscris-toi comme client ou administrateur.</p>

        <?php if ($message): ?>
            <div class="message <?php echo $isError ? 'error' : ''; ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="firstName" placeholder="Votre prénom" required>
            </div>

            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="lastName" placeholder="Votre nom" required>
            </div>

            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" placeholder="exemple@mail.com" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Votre mot de passe" required>
            </div>

            <div class="form-group">
                <label>Rôle</label>
                <select name="role">
                    <option value="CLIENT">Client</option>
                    <option value="ADMIN">Admin</option>
                </select>
            </div>

            <button type="submit" class="button-primary">S'inscrire</button>
        </form>

        <div class="bottom-link">
            Déjà un compte ? <a href="login.php">Se connecter</a>
        </div>
    </div>
</div>

</body>
</html>
