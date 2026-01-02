<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Gestion des tâches</span>
    <a href="logout.php" class="btn btn-danger">Déconnexion</a>
</nav>

<div class="container mt-4">
    <h4>Bienvenue <?= $user['nom'] ?></h4>

    <a href="taches.php" class="btn btn-success mt-3">Gérer les tâches</a>

    <?php if ($user['role'] == 'admin') { ?>
        <div class="alert alert-info mt-3">
            Vous êtes Administrateur
        </div>
    <?php } ?>
</div>

</body>
</html>
