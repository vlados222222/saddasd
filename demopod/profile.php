<?
session_start();
$user = $_SESSION['user'];
require_once('db.php');
if ($_POST && $_POST['action'] === 'zv') {
    $kurs = $_POST['kurs'];
    $date = $_POST['date'];
    $oplata = $_POST['oplata'];

    $sql = "INSERT INTO zaiv (kurs, date, oplata, user, status) VALUES ('$kurs', '$date', '$oplata', '$user', 'Новая')";
    $conn -> query($sql);
    header('Location: profile.php');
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
    <h1>Формирование заявки</h1>
    <div>
        <a href="login.php">Авторизация</a>
        <a href="sign.php">Рестрация</a>
        <a href="zaiv.php">Просмотр своих заявок</a>
        <a href="logout.php">Выйти из аккаунта</a>
    </div>
    <form action="" method="post">
        <input type="hidden" name="action" value="zv">
        <input type="text" placeholder="Наименование курса" name="kurs" required>
        <input type="date" placeholder="Дата" name="date" required>
        <select name="oplata" id="">
            <option value="Наличными">Наличными</option>
            <option value="Переводом">Переводом</option>
            <option value="По номеру телефона">По номеру телефона</option>
        </select>
        <button type="submit">Отправить заявку</button>
    </form>
</body>
</html>