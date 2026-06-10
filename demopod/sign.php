<?
session_start();
require_once('db.php');
if ($_POST && $_POST['action'] === 'rg') {
    $login = $_POST['login'];
    $pass = $_POST['pass'];
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql2 = "SELECT * FROM users WHERE login = '$login'";
    $result = $conn -> query($sql2);
    if ($result -> num_rows > 0) {
        $_SESSION['msg2'] = 'Данный пользователь уже существует, введите уникальный логин';
        header('Location: sign.php');
    } else {
        $sql = "INSERT INTO users (login, pass, fio, phone, email) VALUES ('$login' , '$pass', '$fio', '$phone', '$email')";
        $conn -> query($sql);
        header('Location: login.php');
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
    <h1>Регистрация</h1>
    <div>
        <a href="login.php">Авторизация</a>
        <a href="sign.php">Рестрация</a>
    </div>
    <form action="" method="post">
        <input type="hidden" name="action" value="rg">
        <input type="text" placeholder="Логин" name="login" required>
        <input type="text" placeholder="Пароль" name="pass" required>
        <input type="text" placeholder="ФИО" name="fio" required>
        <input type="text" placeholder="Телефон" name="phone" required>
        <input type="text" placeholder="Почта" name="email" required>
        <button type="submit">Создать пользователя</button><br>
        <span><?=$_SESSION['msg2'];?></span>
    </form>
</body>
</html>