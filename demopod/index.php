<?
session_start();
$_SESSION['msg'] = '';
$_SESSION['msg2'] = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
    </style>
</head>
<body>
    <h1>Главное меню</h1>
    <div>
        <a href="login.php">Авторизация</a>
        <a href="sign.php">Рестрация</a>
    </div>
</body>
</html>