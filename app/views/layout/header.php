<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Marrakech Food Lovers'; ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/public/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <h1><a href="<?= BASE_URL ?>/">🍽️ Marrakech Food Lovers</a></h1>
            </div>
            <nav class="navbar-nav">
                <a href="<?= BASE_URL ?>/recettes" class="nav-link">Toutes les recettes</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE_URL ?>/recettes/my" class="nav-link">Mes recettes</a>
                    <span class="user-welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="<?= BASE_URL ?>/users/logout" class="nav-link">Logout</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/users/login" class="nav-link">Login</a>
                    <a href="<?= BASE_URL ?>/users/register" class="nav-link nav-link-active">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">