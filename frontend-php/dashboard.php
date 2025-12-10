<?php
require_once 'config.php';

if (!isset($_SESSION['token'])) {
    header('Location: login.php');
    exit;
}

$firstName = $_SESSION['firstName'] ?? '';
$lastName  = $_SESSION['lastName'] ?? '';
$email     = $_SESSION['email'] ?? '';
$roles     = $_SESSION['roles'] ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="app-header">
    <div class="logo">Ecommerce Demo</div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Déconnexion</a>
    </nav>
</header>

<div class="page-wrapper">
    <div class="card">
        <h2>Bonjour <?php echo htmlspecialchars($firstName); ?> 👋</h2>
        <p class="subtitle">Tu es connecté à l'API Spring Boot.</p>

        <p><strong>Nom complet :</strong><br>
            <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?>
        </p>

        <p><strong>Email :</strong><br>
            <?php echo htmlspecialchars($email); ?>
        </p>

        <p><strong>Rôle(s) :</strong><br>
            <?php if (!empty($roles)): ?>
                <?php foreach ($roles as $role): ?>
                    <span class="badge-role"><?php echo htmlspecialchars($role); ?></span>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="badge-role">Aucun rôle</span>
            <?php endif; ?>
        </p>

        <a href="logout.php" class="logout-link">Se déconnecter</a>
    </div>
</div>

</body>
</html>
