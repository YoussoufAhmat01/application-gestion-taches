<?php
session_start();
include("db.php");

if (isset($_POST['login'])) {
    $login = $_POST['login'];
    $password = sha1($_POST['password']);

    $sql = "SELECT * FROM utilisateurs WHERE login=? AND mot_de_passe=?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
    } else {
        echo "Login ou mot de passe incorrect";
    }
}
?>

<form method="POST">
    <input type="text" name="login" placeholder="Login"><br><br>
    <input type="password" name="password" placeholder="Mot de passe"><br><br>
    <button>Connexion</button>
</form>
