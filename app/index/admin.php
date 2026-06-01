<?php
    require_once '../../app/conn/conn.php';
    require_once '../../app/logic/admin/yavka_function.php';
if(!isset($_COOKIE['login'])){
    header('Location: ../../logout.php');
}
if($_COOKIE['isAdmin'] !=1){
    header('Location: ./user.php');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Водить.РФ: Админ-панель</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/page/user.css">
    <link rel="stylesheet" href="../../css/page/admin.css">
    <link rel="stylesheet" href="https://unpkg.com/animate.css">
</head>
<body>
    <header>
        <img src="../../img/logo.jpg" alt="логотип">
        <h1>Водить.РФ: Админ-панель</h1>
    </header>
    <nav>
        <a href="#" class="active_but">Админ-панель</a>
        <a href="../../logout.php">Выход</a>
    </nav>
    <main>
        <div class="admin_table">
            <h2>Все заявки</h2>
            <?php
                include '../../app/logic/admin/yavka_all.php';
            ?>
            <br>
        </div>

    </main>
    <footer>
        &copy; Водить.РФ 2026
    </footer>
</body>
</html>