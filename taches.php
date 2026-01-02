<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];

/* AJOUT */
if (isset($_POST['titre'])) {
    $db->prepare(
        "INSERT INTO taches (titre, statut, user_id) VALUES (?, 'en cours', ?)"
    )->execute([$_POST['titre'], $user['id']]);
}

/* SUPPRESSION */
if (isset($_GET['delete'])) {
    if ($user['role'] == 'admin') {
        $db->prepare("DELETE FROM taches WHERE id=?")
           ->execute([$_GET['delete']]);
    }
}

/* LISTE */
if ($user['role'] == 'admin') {
    $taches = $db->query("SELECT * FROM taches")->fetchAll();
} else {
    $stmt = $db->prepare("SELECT * FROM taches WHERE user_id=?");
    $stmt->execute([$user['id']]);
    $taches = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Mes tâches</h3>

    <form method="POST" class="mb-3">
        <input type="text" name="titre" class="form-control" placeholder="Nouvelle tâche" required>
        <button class="btn btn-primary mt-2">Ajouter</button>
    </form>

    <table class="table table-bordered">
        <tr>
            <th>Titre</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
        <?php foreach ($taches as $t) { ?>
        <tr>
            <td><?= $t['titre'] ?></td>
            <td><?= $t['statut'] ?></td>
            <td>
                <?php if ($user['role'] == 'admin') { ?>
                    <a href="?delete=<?= $t['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">Retour</a>
</div>

</body>
</html>
