<?
session_start();
require_once('db.php');
if ($_POST && $_POST['action'] === 'lg') {
    $login = $_POST['login'];
    $pass = $_POST['pass'];
    $sql = "SELECT * FROM users WHERE login = '$login' AND pass = '$pass'";
    $result = $conn -> query($sql);
    if ($login == 'admin' && $pass = 'admin'){
        header('Location: admin.php');
    } else {
        if ($result -> num_rows > 0 ) {
        $_SESSION['user'] = $login;
        header('Location: profile.php');
    } else {
        $_SESSION['msg'] = 'Повторите попытку';
        header('Location: login.php');
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Авторизация</h1>
    <div>
        <a href="login.php">Авторизация</a>
        <a href="sign.php">Рестрация</a>
    </div>
    <form action="" method="post">
        <input type="hidden" name="action" value="lg">
        <input type="text" placeholder="Логин" name="login" required>
        <input type="text" placeholder="Пароль" name="pass" required>
        <button type="submit">Авторизация</button>
    </form>
    <span><?= $_SESSION['msg']?></span>
</body>
</html>