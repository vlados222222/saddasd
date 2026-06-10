<?php
require_once('db.php');
$sql = "SELECT * FROM zaiv";
$result = $conn -> query($sql);
if ($_POST){
    $status = $_POST['status'];
    $id = $_POST['id'];
    $sql2 = "UPDATE zaiv SET status = '$status' WHERE id = '$id'";
    $conn -> query($sql2);
    header('Location: admin.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .bb {
            border: 1px solid red;
        }
    </style>
</head>
<body>
    <? while ($row = $result -> fetch_assoc()):?>
    <span>ID: <?= $row['id'];?></span>
    <span>Пользователь: <?= $row['user'];?></span>
    <span>Курс: <?= $row['kurs'];?></span>
    <span>Статус: <?= $row['status'];?></span>
    <form action="" method="post" class='bb'>
        <input type="hidden" name="id" value="<?= $row['id'];?>">
        <select name="status" id="">
            <option>Выберете кннопкиу</option>
            <option value="Идет обучение">Идет обучение</option>
            <option value="Обучение завершено">Обучение завершено</option>
        </select>
        <button>Отправить</button>
    </form>
    <br>
    <? endwhile;?>
</body>
</html>