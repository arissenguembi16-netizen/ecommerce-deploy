<?php
require_once 'config.php';

$message = null;
$isError = false;
$success = false;

// Email par défaut : celui qui vient de s'inscrire
$defaultEmail = $_SESSION['pending_email'] ?? ($_GET['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Si on clique sur "Renvoyer le code"
    if (isset($_POST['resend'])) {

        $email = $_POST['email'] ?? '';

        if (empty($email)) {
            $message = "Veuillez renseigner votre email.";
            $isError = true;
        } else {
            $endpoint = '/auth/resend-otp?email=' . urlencode($email);
            $result = call_api('POST', $endpoint, null);

            if ($result['httpCode'] >= 200 && $result['httpCode'] < 300) {
                $message = is_string($result['data']) ? $result['data'] : "Un nouveau code OTP a été envoyé à votre email.";
                $isError = false;
            } else {
                $isError = true;
                if (is_array($result['data']) && isset($result['data']['message'])) {
                    $message = $result['data']['message'];
                } else {
                    $message = "Erreur : " . json_encode($result['data'], JSON_UNESCAPED_UNICODE);
                }
            }
        }

    } else { // Validation du code OTP

        $email = $_POST['email'] ?? '';
        $code  = $_POST['code'] ?? '';

        if (empty($email) || empty($code)) {
            $message = "Veuillez renseigner votre email et le code OTP.";
            $isError = true;
        } else {

            $payload = [
                "email" => $email,
                "code"  => $code
            ];

            $result = call_api('POST', '/auth/verify-otp', $payload);

            if ($result['httpCode'] >= 200 && $result['httpCode'] < 300) {

                if (is_array($result['data']) && isset($result['data']['message'])) {
                    $message = $result['data']['message'];
                } else {
                    $message = is_string($result['data']) ? $result['data'] : "Compte activé avec succès.";
                }

                $isError = false;
                $success = true;
                unset($_SESSION['pending_email']);

            } else {
                $isError = true;
                if (is_array($result['data']) && isset($result['data']['message'])) {
                    $message = $result['data']['message'];
                } else {
                    $message = "Erreur : " . json_encode($result['data'], JSON_UNESCAPED_UNICODE);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Activation du compte</title>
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
        <h2>Activer votre compte</h2>
        <p class="subtitle">
            Entrez le code OTP que vous avez reçu par email pour activer votre compte.
        </p>

        <?php if ($message): ?>
            <div class="message <?php echo $isError ? 'error' : ''; ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($defaultEmail, ENT_QUOTES, 'UTF-8'); ?>"
                       placeholder="exemple@mail.com" required>
            </div>

            <div class="form-group">
                <label>Code OTP</label>
                <input type="text" name="code" placeholder="Code reçu par email" required>
            </div>

            <button type="submit" class="button-primary">Valider le code</button>
        </form>

        <form method="post" style="margin-top: 10px;">
            <input type="hidden" name="email"
                   value="<?php echo htmlspecialchars($defaultEmail, ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" name="resend" class="button-primary" style="background:#6b7280;">
                Renvoyer un nouveau code
            </button>
        </form>

        <div class="bottom-link">
            Compte déjà activé ? <a href="login.php">Se connecter</a>
        </div>
    </div>
</div>

</body>
</html>
