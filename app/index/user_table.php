<?php
    require_once '../../app/conn/conn.php';
if(!isset($_COOKIE['login'])){
    header('Location: ../../logout.php');
}
if($_COOKIE['isAdmin'] !=0){
    header('Location: ./admin.php');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Водить.РФ: Мои заявки</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/page/user.css">
    <link rel="stylesheet" href="https://unpkg.com/animate.css">
</head>
<body>
    <header>
        <img src="../../img/logo.jpg" alt="логотип">
        <h1>Водить.РФ: Мои заявки</h1>
    </header>
    <nav>
        <a href="./user.php">Запись на обучение</a>
        <a href="#" class="active_but">Мои заявки</a>
        <a href="../../logout.php">Выход</a>
    </nav>
    <main>
        <div class="user_table">
            <h2>Мои заявки</h2>
            <?php
                include '../../app/logic/user/yavka_my.php';
            ?>
            <br>
        </div>

    </main>
    <footer>
        &copy; Водить.РФ 2026
    </footer>
</body>
</html>