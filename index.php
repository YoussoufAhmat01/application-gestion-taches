<?php
session_start();
include("db.php");

$error = "";

if (isset($_POST['login'])) {
    $login = $_POST['login'];
    $password = sha1($_POST['password']); 

    $sql = "SELECT * FROM utilisateurs WHERE login=? AND mot_de_passe=?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Login ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto card p-4">
        <h3 class="text-center">Connexion</h3>

        <?php if ($error) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="login" class="form-control mb-3" placeholder="Login" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
            <button class="btn btn-primary w-100">Se connecter</button>
        </form>
    </div>
</div>

</body>
</html>
