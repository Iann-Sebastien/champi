<?php
session_save_path("./session"); 
session_start();
echo md5("motdepasse")."\n";
echo sha1("motdepasse")."\n";
echo sha1("motdepasse")."\n";
if (isset($_GET['logout']))
{
    session_destroy();
    header("location:index.php");
    die;
}
if (isset($_POST['login']))
{
    $pdo = new PDO("sqlite:../database/db.sqlite");
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $sql = "SELECT * FROM user WHERE username=?";
    $stmt = $pdo -> prepare($sql);
    $stmt -> execute([$username]);
    $user = $stmt -> fetch();
    if ($user !== false && $user['password'] === $password)
    {
        $_SESSION['estLogue'] = true;
        header("location:fiche.php?id=4");
        die;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form action="login.php" method="post">
        <label for="username">
            <div>
                Usager :
                <input type="text" name="username">
            </div>
        </label>
        <label for="password">
            <div>
                Mot de passe :
                <input type="password" name="password">
            </div>
        </label>
        <input type="hidden" name="login">
        <input type="submit" value="Login">
    </form>
</body>
</html>