<?
session_start();
$user = $_SESSION['user'];
require_once('db.php');
$sql = "SELECT * FROM zaiv WHERE user = '$user'";
$result = $conn -> query($sql);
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
        <a href="profile.php">Отправка заявку</a>
    </div>
    <div>
        <h1>Мои заявки</h1>
        <?
        while ($row = $result -> fetch_assoc()){
            if ($row['status'] == 'Обучение завершено'){
                echo '<span>Курс: ', $row['kurs'], '</span>';
                echo '<span>Дата: ', $row['date'], '</span>';
                echo '<span>Оплата: ', $row['oplata'], '</span>';
                echo '<span>Статус: ', $row['status'], '</span>';
                echo '<input placeholder="Оставить отзыв">';
                echo '<button>Отпарвить</button>';
                echo '<br>';
            } else {
                echo '<span>Курс: ', $row['kurs'], '</span>';
                echo '<span>Дата: ', $row['date'], '</span>';
                echo '<span>Оплата: ', $row['oplata'], '</span>';
                echo '<span>Статус: ', $row['status'], '</span>';
            }
        }
        ?>
    </div>
</body>
</html>